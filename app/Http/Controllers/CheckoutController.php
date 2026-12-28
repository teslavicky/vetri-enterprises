<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty!');
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    public function place(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'mobile' => 'required|digits:10',
            'email' => 'nullable|email|max:255',
            'gstin' => 'nullable|string|size:15',
            'address' => 'required|string|max:2000',
            'city' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'pincode' => 'required|digits:6',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty!');
        }

        try {
            $order = DB::transaction(function () use ($validated, $cart) {

                $subtotal = 0;
                $taxTotal = 0;
                $grandTotal = 0;
                $itemsData = [];

                foreach ($cart as $productId => $item) {

                    $quantity = (int) $item['quantity'];

                    if ($quantity < 1) {
                        throw new \Exception('Invalid product quantity.');
                    }

                    $product = Product::where('id', $productId)
                        ->where('is_active', true)
                        ->first();

                    if (!$product) {
                        throw new \Exception(
                            'A product in your cart is unavailable.'
                        );
                    }

                    // Get latest applicable retail price
                    $price = ProductPrice::where('product_id', $product->id)
                        ->where('price_type', 'retail')
                        ->where('is_active', true)
                        ->where('min_quantity', '<=', $quantity)
                        ->where(function ($query) use ($quantity) {
                            $query->whereNull('max_quantity')
                                ->orWhere('max_quantity', '>=', $quantity);
                        })
                        ->orderByDesc('min_quantity')
                        ->value('unit_price');

                    if ($price === null) {
                        throw new \Exception(
                            'Retail price unavailable for ' . $product->name
                        );
                    }

                    // Get latest received purchase price (GST exclusive)
                    $purchasePrice = DB::table('purchase_items')
                        ->join(
                            'purchases',
                            'purchase_items.purchase_id',
                            '=',
                            'purchases.id'
                        )
                        ->where('purchase_items.product_id', $product->id)
                        ->where('purchases.status', 'received')
                        ->orderByDesc('purchases.purchase_date')
                        ->orderByDesc('purchases.id')
                        ->value('purchase_items.purchase_price');

                    // Check and reserve available stock
                    Inventory::firstOrCreate(
                        ['product_id' => $product->id],
                        [
                            'stock_quantity' => 0,
                            'reserved_quantity' => 0,
                            'low_stock_threshold' => 5,
                        ]
                    );

                    $inventory = Inventory::where(
                        'product_id',
                        $product->id
                    )->lockForUpdate()->first();

                    $availableStock =
                        $inventory->stock_quantity -
                        $inventory->reserved_quantity;

                    if ($availableStock < $quantity) {
                        throw new \Exception(
                            'Insufficient stock for ' . $product->name .
                            '. Available stock: ' . $availableStock
                        );
                    }

                    // Retail price includes GST
                    $grossAmount = round(
                        (float) $price * $quantity,
                        2
                    );

                    $gstRate = (float) $product->gst_rate;

                    if ($gstRate > 0) {
                        $taxableAmount = round(
                            $grossAmount / (1 + ($gstRate / 100)),
                            2
                        );

                        $taxAmount = round(
                            $grossAmount - $taxableAmount,
                            2
                        );
                    } else {
                        $taxableAmount = $grossAmount;
                        $taxAmount = 0;
                    }

                    $subtotal += $taxableAmount;
                    $taxTotal += $taxAmount;
                    $grandTotal += $grossAmount;

                    $itemsData[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'price' => (float) $price,
                        'purchase_price' => $purchasePrice !== null
                            ? (float) $purchasePrice
                            : null,
                        'gst_rate' => $gstRate,
                        'taxable_amount' => $taxableAmount,
                        'tax_amount' => $taxAmount,
                        'line_total' => $grossAmount,
                    ];

                    // Reserve stock immediately
                    $inventory->increment(
                        'reserved_quantity',
                        $quantity
                    );
                }

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_number' => 'VE-' . strtoupper(Str::random(10)),
                    'order_status' => 'pending',
                    'payment_status' => 'unpaid',

                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['email'] ?? null,
                    'customer_phone' => $validated['mobile'],
                    'billing_gstin' => $validated['gstin'] ?? null,

                    'billing_address' => implode(', ', [
                        $validated['address'],
                        $validated['city'],
                        $validated['district'],
                        $validated['state'],
                        $validated['pincode'],
                    ]),

                    'shipping_address' => implode(', ', [
                        $validated['address'],
                        $validated['city'],
                        $validated['district'],
                        $validated['state'],
                        $validated['pincode'],
                    ]),

                    'place_of_supply' => $validated['state'],
                    'subtotal' => $subtotal,
                    'discount_total' => 0,
                    'tax_total' => $taxTotal,
                    'shipping_total' => 0,
                    'grand_total' => $grandTotal,
                    'currency' => 'INR',
                ]);

                foreach ($itemsData as $item) {

                    $product = $item['product'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'sku_snapshot' => $product->sku,
                        'product_name_snapshot' => $product->name,
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['price'],
                        'purchase_price_snapshot' => $item['purchase_price'],
                        'discount_amount' => 0,
                        'hsn_code' => $product->hsn_code,
                        'gst_rate' => $item['gst_rate'],
                        'tax_amount' => $item['tax_amount'],
                        'line_total' => $item['line_total'],
                    ]);
                }

                return $order;
            }, 3);

            // Clear cart only after successful order creation
            session()->forget('cart');

            return view('checkout.success', compact('order'));

        } catch (Throwable $e) {

            return back()
                ->withInput()
                ->with('error', 'Order could not be saved: ' . $e->getMessage());
        }
    }
}
