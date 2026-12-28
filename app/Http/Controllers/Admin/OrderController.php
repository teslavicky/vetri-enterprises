<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Inventory;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('user', 'items')
            ->latest()
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load('user', 'items.product');

        return view('admin.orders.show', compact('order'));
    }

    // Download Estimate PDF
    public function estimate(Order $order)
    {
        $order->load('items');

        $estimateNumber = 'EST-' . $order->order_number;
        $estimateDate = $order->created_at;
        $validUntil = $estimateDate->copy()->addDays(7);

        $pdf = Pdf::loadView('admin.orders.estimate', compact(
            'order',
            'estimateNumber',
            'estimateDate',
            'validUntil'
        ));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download(
            'Estimate-' . $order->order_number . '.pdf'
        );
    }

    public function confirmPayment(Order $order): RedirectResponse
    {
        try {
            DB::transaction(function () use ($order) {

                $order = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($order->payment_status === 'paid') {
                    throw new \Exception('Payment is already confirmed.');
                }

                if ($order->order_status !== 'pending') {
                    throw new \Exception('Only pending orders can be confirmed.');
                }

                if (!in_array($order->payment_status, ['unpaid', 'pending'])) {
                    throw new \Exception('This payment cannot be confirmed.');
                }

                $items = $order->items()->get();

                foreach ($items as $item) {

                    if (!$item->product_id) {
                        throw new \Exception('An order product is unavailable.');
                    }

                    $inventory = Inventory::where(
                        'product_id',
                        $item->product_id
                    )->lockForUpdate()->first();

                    if (!$inventory) {
                        throw new \Exception('Inventory record not found.');
                    }

                    if (
                        $inventory->reserved_quantity < $item->quantity ||
                        $inventory->stock_quantity < $item->quantity
                    ) {
                        throw new \Exception(
                            'Reserved or physical stock is insufficient.'
                        );
                    }

                    $inventory->decrement('stock_quantity', $item->quantity);
                    $inventory->decrement('reserved_quantity', $item->quantity);
                }

                $order->update([
                    'payment_status' => 'paid',
                    'order_status' => 'confirmed',
                ]);
            }, 3);

            return back()->with(
                'success',
                'Payment confirmed and stock updated successfully.'
            );

        } catch (Throwable $e) {

            return back()->with(
                'error',
                'Payment confirmation failed: ' . $e->getMessage()
            );
        }
    }

    public function updateStatus(
        Order $order,
        string $status
    ): RedirectResponse {
        try {
            DB::transaction(function () use ($order, $status) {

                $order = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $allowedTransitions = [
                    'confirmed' => 'processing',
                    'processing' => 'shipped',
                    'shipped' => 'delivered',
                ];

                if ($order->payment_status !== 'paid') {
                    throw new \Exception(
                        'Only paid orders can move to the next status.'
                    );
                }

                if (!isset($allowedTransitions[$order->order_status])) {
                    throw new \Exception(
                        'This order cannot be moved to another status.'
                    );
                }

                if ($allowedTransitions[$order->order_status] !== $status) {
                    throw new \Exception(
                        'Invalid order status transition.'
                    );
                }

                $order->update([
                    'order_status' => $status,
                ]);
            }, 3);

            return back()->with(
                'success',
                'Order status updated to ' . ucfirst($status) . ' successfully.'
            );

        } catch (Throwable $e) {

            return back()->with(
                'error',
                'Status update failed: ' . $e->getMessage()
            );
        }
    }

    public function cancel(Order $order): RedirectResponse
    {
        try {
            DB::transaction(function () use ($order) {

                $order = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($order->order_status === 'cancelled') {
                    throw new \Exception('Order is already cancelled.');
                }

                if ($order->payment_status === 'paid') {
                    throw new \Exception(
                        'Paid orders require a separate refund process.'
                    );
                }

                foreach ($order->items as $item) {

                    if (!$item->product_id) {
                        throw new \Exception(
                            'An order product is unavailable. Manual stock review is required.'
                        );
                    }

                    $inventory = Inventory::where(
                        'product_id',
                        $item->product_id
                    )->lockForUpdate()->first();

                    if (!$inventory) {
                        throw new \Exception('Inventory record not found.');
                    }

                    if ($inventory->reserved_quantity < $item->quantity) {
                        throw new \Exception(
                            'Reserved stock is insufficient to cancel this order.'
                        );
                    }

                    $inventory->decrement(
                        'reserved_quantity',
                        $item->quantity
                    );
                }

                $order->update([
                    'order_status' => 'cancelled',
                ]);
            }, 3);

            return back()->with(
                'success',
                'Order cancelled and reserved stock released.'
            );

        } catch (Throwable $e) {

            return back()->with(
                'error',
                'Order cancellation failed: ' . $e->getMessage()
            );
        }
    }
}
