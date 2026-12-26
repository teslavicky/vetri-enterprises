<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('supplier')
            ->latest()
            ->paginate(15);

        return view('admin.purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.purchases.create', compact(
            'suppliers',
            'products'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'invoice_number' => 'required|string|max:255',
            'purchase_date' => 'required|date',
            'notes' => 'nullable|string',

            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.purchase_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {

            $subtotal = 0;
            $taxAmount = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                $quantity = (int) $item['quantity'];
                $price = (float) $item['purchase_price'];
                $gstRate = (float) $product->gst_rate;

                $baseAmount = $quantity * $price;
                $tax = round($baseAmount * $gstRate / 100, 2);
                $lineTotal = $baseAmount + $tax;

                $subtotal += $baseAmount;
                $taxAmount += $tax;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'purchase_price' => $price,
                    'gst_rate' => $gstRate,
                    'tax_amount' => $tax,
                    'line_total' => $lineTotal,
                ];
            }

            $purchase = Purchase::create([
                'supplier_id' => $validated['supplier_id'],
                'invoice_number' => $validated['invoice_number'],
                'purchase_date' => $validated['purchase_date'],
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'grand_total' => $subtotal + $taxAmount,
                'notes' => $validated['notes'] ?? null,
                'status' => 'received',
            ]);

            foreach ($itemsData as $item) {
                $purchase->items()->create($item);

                $inventory = Inventory::firstOrCreate(
                    ['product_id' => $item['product_id']],
                    [
                        'stock_quantity' => 0,
                        'reserved_quantity' => 0,
                        'low_stock_threshold' => 5,
                    ]
                );

                $inventory->increment(
                    'stock_quantity',
                    $item['quantity']
                );
            }
        });

        return redirect()
            ->route('admin.purchases.index')
            ->with('success', 'Purchase saved and stock updated successfully.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load('supplier', 'items.product');

        return view('admin.purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase)
    {
        abort(404);
    }

    public function update(Request $request, Purchase $purchase)
    {
        abort(404);
    }

    public function destroy(Purchase $purchase)
    {
        abort(404);
    }
}
