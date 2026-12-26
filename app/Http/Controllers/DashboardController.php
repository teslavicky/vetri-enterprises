<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\InvoiceDocument;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalOrders = Order::where('user_id', $userId)->count();

        $pendingOrders = Order::where('user_id', $userId)
            ->where('order_status', 'pending')
            ->count();

        $completedOrders = Order::where('user_id', $userId)
            ->where('order_status', 'delivered')
            ->count();

        $recentOrders = Order::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $invoiceDocuments = InvoiceDocument::where('user_id', $userId)
            ->latest()
            ->get();

        return view('dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'recentOrders',
            'invoiceDocuments'
        ));
    }
}