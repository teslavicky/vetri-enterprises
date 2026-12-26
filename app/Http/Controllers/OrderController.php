<?php
namespace App\Http\Controllers;

use App\Models\Order;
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
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $order->load('items');

        return view('orders.show', compact('order'));
    }
}
