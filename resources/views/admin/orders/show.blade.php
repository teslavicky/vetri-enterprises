<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Order Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div style="background:#dcfce7;color:#166534;padding:12px;margin-bottom:16px;border-radius:6px;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div style="background:#fee2e2;color:#991b1b;padding:12px;margin-bottom:16px;border-radius:6px;">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-bold mb-4">
                    Order #{{ $order->order_number }}
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
                        <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                        <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                    </div>

                    <div>
                        <p><strong>Order Status:</strong> {{ ucfirst($order->order_status) }}</p>
                        <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>
                        <p><strong>Date:</strong> {{ $order->created_at->format('d-m-Y h:i A') }}</p>
                    </div>
                </div>

                <hr class="my-5">

                <h3 class="font-bold text-lg mb-3">Order Items</h3>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr style="background:#f3f4f6;">
                                <th class="border p-3 text-left">Product</th>
                                <th class="border p-3">Quantity</th>
                                <th class="border p-3">Price</th>
                                <th class="border p-3">GST</th>
                                <th class="border p-3">Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="border p-3">
                                        {{ $item->product_name_snapshot }}
                                    </td>
                                    <td class="border p-3 text-center">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="border p-3 text-center">
                                        ₹{{ number_format($item->unit_price, 2) }}
                                    </td>
                                    <td class="border p-3 text-center">
                                        {{ number_format($item->gst_rate, 2) }}%
                                    </td>
                                    <td class="border p-3 text-center">
                                        ₹{{ number_format($item->line_total, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 text-right space-y-2">
                    <p>Subtotal: ₹{{ number_format($order->subtotal, 2) }}</p>
                    <p>GST: ₹{{ number_format($order->tax_total, 2) }}</p>
                    <p>Shipping: ₹{{ number_format($order->shipping_total, 2) }}</p>

                    <p class="text-xl font-bold">
                        Grand Total: ₹{{ number_format($order->grand_total, 2) }}
                    </p>
                </div>

                <hr class="my-6">

                <!-- PAYMENT CONFIRMATION AND CANCELLATION -->

                @if ($order->payment_status === 'unpaid' && $order->order_status === 'pending')

                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px;">

                        <form method="POST"
                              action="{{ route('admin.orders.confirm-payment', $order->id) }}"
                              onsubmit="return confirm('Are you sure payment has been received? This will update stock.');">
                            @csrf

                            <button type="submit"
                                    style="background:#16a34a;color:white;padding:12px 24px;border-radius:6px;border:0;cursor:pointer;">
                                Confirm Payment
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('admin.orders.cancel', $order->id) }}"
                              onsubmit="return confirm('Are you sure you want to cancel this order?');">
                            @csrf

                            <button type="submit"
                                    style="background:#dc2626;color:white;padding:12px 24px;border-radius:6px;border:0;cursor:pointer;">
                                Cancel Order
                            </button>
                        </form>

                    </div>

                @endif

                <!-- ORDER STATUS MANAGEMENT -->

                @if ($order->payment_status === 'paid')

                    <h3 class="font-bold text-lg mb-3">
                        Order Status Management
                    </h3>

                    <p class="mb-4">
                        Current Status:
                        <strong>{{ ucfirst($order->order_status) }}</strong>
                    </p>

                    <div style="display:flex;gap:12px;flex-wrap:wrap;">

                        @if ($order->order_status === 'confirmed')
                            <form method="POST"
                                  action="{{ route('admin.orders.update-status', [$order->id, 'processing']) }}"
                                  onsubmit="return confirm('Move this order to Processing?');">
                                @csrf
                                <button type="submit"
                                        style="background:#2563eb;color:white;padding:12px 24px;border:0;border-radius:6px;cursor:pointer;">
                                    Start Processing
                                </button>
                            </form>
                        @endif

                        @if ($order->order_status === 'processing')
                            <form method="POST"
                                  action="{{ route('admin.orders.update-status', [$order->id, 'shipped']) }}"
                                  onsubmit="return confirm('Mark this order as Shipped?');">
                                @csrf
                                <button type="submit"
                                        style="background:#7c3aed;color:white;padding:12px 24px;border:0;border-radius:6px;cursor:pointer;">
                                    Mark as Shipped
                                </button>
                            </form>
                        @endif

                        @if ($order->order_status === 'shipped')
                            <form method="POST"
                                  action="{{ route('admin.orders.update-status', [$order->id, 'delivered']) }}"
                                  onsubmit="return confirm('Mark this order as Delivered?');">
                                @csrf
                                <button type="submit"
                                        style="background:#059669;color:white;padding:12px 24px;border:0;border-radius:6px;cursor:pointer;">
                                    Mark as Delivered
                                </button>
                            </form>
                        @endif

                        @if ($order->order_status === 'delivered')
                            <p style="background:#dcfce7;color:#166534;padding:12px;border-radius:6px;">
                                Order successfully delivered.
                            </p>
                        @endif

                    </div>

                @endif

                <!-- HIGHLIGHTED BACK TO ORDERS BUTTON -->

                <div class="mt-6">
                    <a href="{{ route('admin.orders.index') }}"
                       style="
                           display:inline-flex;
                           align-items:center;
                           justify-content:center;
                           gap:10px;
                           background:#2563eb;
                           color:#ffffff;
                           font-weight:700;
                           padding:12px 24px;
                           border-radius:8px;
                           text-decoration:none;
                           box-shadow:0 3px 6px rgba(0,0,0,0.15);
                           transition:all 0.2s ease;
                       "
                       onmouseover="this.style.background='#1d4ed8';this.style.transform='translateY(-2px)'"
                       onmouseout="this.style.background='#2563eb';this.style.transform='translateY(0)'">

                        <span style="font-size:20px;">←</span>
                        <span>Back to Orders</span>

                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
