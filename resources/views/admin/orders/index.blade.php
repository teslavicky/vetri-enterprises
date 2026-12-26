
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Order Management
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Order No.</th>
                            <th class="p-3">Customer</th>
                            <th class="p-3">Date</th>
                            <th class="p-3">Amount</th>
                            <th class="p-3">Order Status</th>
                            <th class="p-3">Payment</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr class="border-t">
                                <td class="p-3 font-semibold">
                                    {{ $order->order_number }}
                                </td>
                                <td class="p-3">
                                    {{ $order->customer_name }}
                                </td>
                                <td class="p-3">
                                    {{ $order->created_at->format('d-m-Y') }}
                                </td>
                                <td class="p-3">
                                    ₹{{ number_format($order->grand_total, 2) }}
                                </td>
                                <td class="p-3">
                                    {{ ucfirst($order->order_status) }}
                                </td>
                                <td class="p-3">
                                    {{ ucfirst($order->payment_status) }}
                                </td>
                                <td class="p-3">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="text-blue-600 font-semibold">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-5 text-center">
                                    No orders found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $orders->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
