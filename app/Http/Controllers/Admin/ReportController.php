<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Exports\GrossProfitExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function grossProfit(Request $request)
    {
        $validated = $request->validate([
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->toDateString();

        $orders = Order::with('items')
            ->whereNotIn('order_status', ['cancelled'])
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->orderByDesc('created_at')
            ->get();

        $rows = collect();

        $totalSales = 0;
        $totalPurchaseCost = 0;
        $totalGrossProfit = 0;
        $missingCostCount = 0;

        foreach ($orders as $order) {
            foreach ($order->items as $item) {

                $sales = (float) $item->line_total
                    - (float) $item->tax_amount
                    - (float) $item->discount_amount;

                $hasCost = $item->purchase_price_snapshot !== null;

                $purchaseCost = $hasCost
                    ? (float) $item->purchase_price_snapshot
                        * (int) $item->quantity
                    : null;

                $grossProfit = $hasCost
                    ? $sales - $purchaseCost
                    : null;

                $totalSales += $sales;

                if ($hasCost) {
                    $totalPurchaseCost += $purchaseCost;
                    $totalGrossProfit += $grossProfit;
                } else {
                    $missingCostCount++;
                }

                $rows->push([
                    'date' => $order->created_at,
                    'order_number' => $order->order_number,
                    'product_name' => $item->product_name_snapshot,
                    'quantity' => $item->quantity,
                    'sales' => $sales,
                    'purchase_cost' => $purchaseCost,
                    'gross_profit' => $grossProfit,
                    'cost_available' => $hasCost,
                ]);
            }
        }

        return view('admin.reports.gross-profit', [
            'rows' => $rows,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'totalSales' => $totalSales,
            'totalPurchaseCost' => $totalPurchaseCost,
            'totalGrossProfit' => $totalGrossProfit,
            'missingCostCount' => $missingCostCount,
        ]);
    }

    public function exportGrossProfit(Request $request)
    {
        $validated = $request->validate([
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->toDateString();

        $orders = Order::with('items')
            ->whereNotIn('order_status', ['cancelled'])
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->orderByDesc('created_at')
            ->get();

        $rows = [];

        foreach ($orders as $order) {
            foreach ($order->items as $item) {

                $sales = (float) $item->line_total
                    - (float) $item->tax_amount
                    - (float) $item->discount_amount;

                $hasCost = $item->purchase_price_snapshot !== null;

                $purchaseCost = $hasCost
                    ? (float) $item->purchase_price_snapshot
                        * (int) $item->quantity
                    : null;

                $grossProfit = $hasCost
                    ? $sales - $purchaseCost
                    : null;

                $rows[] = [
                    'date' => $order->created_at,
                    'order_number' => $order->order_number,
                    'product_name' => $item->product_name_snapshot,
                    'quantity' => $item->quantity,
                    'sales' => $sales,
                    'purchase_cost' => $purchaseCost,
                    'gross_profit' => $grossProfit,
                    'cost_available' => $hasCost,
                ];
            }
        }

        return Excel::download(
            new GrossProfitExport($rows),
            'Vetri-Gross-Profit-' . $dateFrom . '-to-' . $dateTo . '.xlsx'
        );
    }
}
