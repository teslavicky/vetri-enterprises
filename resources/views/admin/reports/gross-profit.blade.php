@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Gross Profit Report</h1>
        <p class="text-gray-500 mt-1">
            GST-exclusive sales compared with recorded purchase costs.
        </p>
    </div>

    <!-- DATE FILTER -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-6">
        <form method="GET"
              action="{{ route('admin.reports.gross-profit') }}"
              class="flex flex-wrap items-end gap-4">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Date From
                </label>
                <input type="date"
                       name="date_from"
                       value="{{ $dateFrom }}"
                       class="border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Date To
                </label>
                <input type="date"
                       name="date_to"
                       value="{{ $dateTo }}"
                       class="border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <button type="submit"
                    style="background:#2563eb;color:white;padding:11px 22px;border-radius:8px;font-weight:700;">
                APPLY FILTER
            </button>

            <a href="{{ route('admin.reports.gross-profit') }}"
               style="background:#6b7280;color:white;padding:11px 22px;border-radius:8px;font-weight:700;text-decoration:none;">
                RESET
            </a>

            <button type="button"
                    onclick="window.print()"
                    style="background:#16a34a;color:white;padding:11px 22px;border-radius:8px;font-weight:700;">
                PRINT
            </button>

            <!-- EXCEL EXPORT -->
            <a href="{{ route('admin.reports.gross-profit.export', [
                    'date_from' => $dateFrom,
                    'date_to' => $dateTo
                ]) }}"
               style="background:#15803d;color:white;padding:11px 22px;border-radius:8px;font-weight:700;text-decoration:none;">
                EXPORT EXCEL
            </a>

        </form>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-gray-500 font-medium">
                Total Sales (Excl. GST)
            </p>
            <h2 class="text-2xl font-bold text-blue-700 mt-2">
                ₹{{ number_format($totalSales, 2) }}
            </h2>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-gray-500 font-medium">
                Purchase Cost
            </p>
            <h2 class="text-2xl font-bold text-orange-600 mt-2">
                ₹{{ number_format($totalPurchaseCost, 2) }}
            </h2>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-gray-500 font-medium">
                {{ $totalGrossProfit >= 0 ? 'Gross Profit' : 'Gross Loss' }}
            </p>

            <h2 class="text-2xl font-bold mt-2 {{ $totalGrossProfit >= 0 ? 'text-green-700' : 'text-red-600' }}">
                ₹{{ number_format($totalGrossProfit, 2) }}
            </h2>

            <span class="text-xs font-bold {{ $totalGrossProfit >= 0 ? 'text-green-700' : 'text-red-600' }}">
                {{ $totalGrossProfit >= 0 ? 'PROFIT' : 'LOSS' }}
            </span>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-gray-500 font-medium">
                Items Without Cost
            </p>
            <h2 class="text-2xl font-bold text-red-600 mt-2">
                {{ $missingCostCount }}
            </h2>
        </div>

    </div>

    <!-- PRODUCT DETAILS TABLE -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-800">
                Product-wise Gross Profit Details
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-4">Date</th>
                        <th class="px-4 py-4">Order No.</th>
                        <th class="px-4 py-4">Product</th>
                        <th class="px-4 py-4 text-right">Qty</th>
                        <th class="px-4 py-4 text-right">Sales</th>
                        <th class="px-4 py-4 text-right">Purchase Cost</th>
                        <th class="px-4 py-4 text-right">Gross Profit / Loss</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($rows as $row)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-4">
                                {{ $row['date']->format('d-m-Y') }}
                            </td>

                            <td class="px-4 py-4 font-semibold">
                                {{ $row['order_number'] }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $row['product_name'] }}
                            </td>

                            <td class="px-4 py-4 text-right">
                                {{ $row['quantity'] }}
                            </td>

                            <td class="px-4 py-4 text-right">
                                ₹{{ number_format($row['sales'], 2) }}
                            </td>

                            <td class="px-4 py-4 text-right">
                                @if($row['cost_available'])
                                    ₹{{ number_format($row['purchase_cost'], 2) }}
                                @else
                                    <span class="text-red-600 font-semibold">
                                        Not Available
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-right font-bold">

                                @if($row['cost_available'])

                                    <span class="{{ $row['gross_profit'] >= 0 ? 'text-green-700' : 'text-red-600' }}">
                                        ₹{{ number_format($row['gross_profit'], 2) }}
                                        ({{ $row['gross_profit'] >= 0 ? 'PROFIT' : 'LOSS' }})
                                    </span>

                                @else

                                    <span class="text-gray-500">
                                        Not Available
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="px-4 py-10 text-center text-gray-500">
                                No sales records found for this date range.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

    <!-- CALCULATION NOTE -->
    <div class="mt-5 bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-900">
        <strong>Calculation:</strong>
        Gross Profit = Sales Amount excluding GST − Purchase Cost.
        <br>
        Items without recorded purchase cost are excluded from the
        Gross Profit total and shown separately.
    </div>

</div>

<style>
@media print {
    nav, header, button, form a {
        display: none !important;
    }

    body {
        background: white !important;
    }

    .max-w-7xl {
        max-width: 100% !important;
    }
}
</style>
@endsection
