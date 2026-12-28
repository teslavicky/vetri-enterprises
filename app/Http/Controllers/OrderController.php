<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::where('user_id', Auth::id());

        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        $statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];

        if (in_array($request->status, $statuses, true)) {
            $query->where('order_status', $request->status);
        }

        $payments = ['pending', 'unpaid', 'paid', 'failed', 'refunded'];

        if (in_array($request->payment_status, $payments, true)) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->with('items')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403,
            'Unauthorized access'
        );

        $order->load('items');

        return view('orders.show', compact('order'));
    }

    // CUSTOMER ESTIMATE PDF DOWNLOAD
    public function estimate(Order $order)
    {
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403,
            'Unauthorized access'
        );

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
}
