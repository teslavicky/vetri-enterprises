<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseReturnController extends Controller
{
    public function index()
    {
        $returns = PurchaseReturn::with('supplier')
            ->latest()
            ->paginate(15);

        return view('admin.purchase-returns.index', compact('returns'));
    }

    public function create()
    {
        $purchases = Purchase::with([
            'supplier',
            'items.product',
            'items'
        ])->latest()->get();

        return view('admin.purchase-returns.create', compact('purchases'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'return_number' => 'required|string|max:255|unique:purchase_returns,return_number',
            'return_date' => 'required|date',
            'reason' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.purchase_item_id' => 'required|exists:purchase_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {

            $purchase = Purchase::with('items')
                ->lockForUpdate()
                ->findOrFail($validated['purchase_id']);

            $subtotal = 0;
            $taxAmount = 0;
            $returnItems = [];

            foreach ($validated['items'] as $row) {

                $purchaseItem = $purchase->items()
                    ->where('id', $row['purchase_item_id'])
                    ->first();

                if (!$purchaseItem) {
                    throw ValidationException::withMessages([
                        'items' => 'Selected product does not belong to this purchase.',
                    ]);
                }

                $alreadyReturned = PurchaseReturnItem::where(
                    'purchase_item_id',
                    $purchaseItem->id
                )->sum('quantity');

                $availableQuantity =
                    (float) $purchaseItem->quantity - (float) $alreadyReturned;

                $quantity = (int) $row['quantity'];

                if ($quantity > $availableQuantity) {
                    throw ValidationException::withMessages([
                        'items' => 'Return quantity exceeds the remaining purchased quantity.',
                    ]);
                }

                $baseAmount = $quantity * (float) $purchaseItem->purchase_price;
                $gstRate = (float) $purchaseItem->gst_rate;
                $tax = round($baseAmount * $gstRate / 100, 2);

                $subtotal += $baseAmount;
                $taxAmount += $tax;

                $returnItems[] = [
                    'purchase_item_id' => $purchaseItem->id,
                    'product_id' => $purchaseItem->product_id,
                    'quantity' => $quantity,
                    'purchase_price' => $purchaseItem->purchase_price,
                    'gst_rate' => $gstRate,
                    'tax_amount' => $tax,
                    'line_total' => $baseAmount + $tax,
                ];
            }

            $return = PurchaseReturn::create([
                'purchase_id' => $purchase->id,
                'supplier_id' => $purchase->supplier_id,
                'return_number' => $validated['return_number'],
                'return_date' => $validated['return_date'],
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'grand_total' => $subtotal + $taxAmount,
                'reason' => $validated['reason'] ?? null,
                'status' => 'completed',
            ]);

            foreach ($returnItems as $item) {

                $return->items()->create($item);

                $inventory = Inventory::where(
                    'product_id',
                    $item['product_id']
                )->lockForUpdate()->first();

                if (!$inventory || $inventory->stock_quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => 'Insufficient stock to process this return.',
                    ]);
                }

                $inventory->decrement(
                    'stock_quantity',
                    $item['quantity']
                );
            }
        });

        return redirect()
            ->route('admin.purchase-returns.index')
            ->with('success', 'Purchase return saved and stock updated successfully.');
    }

    public function show(PurchaseReturn $purchaseReturn)
    {
        $purchaseReturn->load([
            'supplier',
            'purchase',
            'items.product',
            'items.purchaseItem'
        ]);

        return view('admin.purchase-returns.show', compact('purchaseReturn'));
    }
}
