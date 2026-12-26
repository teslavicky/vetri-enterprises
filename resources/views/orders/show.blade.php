
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking | Vetri Enterprises</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            color: #222;
        }

        header {
            background: #172554;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        header a {
            color: white;
            text-decoration: none;
            background: #f97316;
            padding: 11px 17px;
            border-radius: 6px;
        }

        .container {
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 18px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        h1 { font-size: 27px; margin-bottom: 10px; }
        h2 { color: #172554; margin-bottom: 15px; }

        .muted { color: #777; font-size: 14px; }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 22px;
        }

        .detail-label {
            color: #777;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .detail-value {
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            background: #e8efff;
            color: #172554;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .tracking {
            margin-top: 28px;
            display: flex;
            justify-content: space-between;
            position: relative;
            gap: 5px;
        }

        .tracking::before {
            content: "";
            position: absolute;
            top: 17px;
            left: 8%;
            right: 8%;
            height: 4px;
            background: #ddd;
        }

        .step {
            position: relative;
            z-index: 1;
            width: 20%;
            text-align: center;
        }

        .circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #ddd;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-weight: bold;
        }

        .step.done .circle {
            background: #159447;
            color: white;
        }

        .step.active .circle {
            background: #f97316;
            color: white;
        }

        .step-title {
            font-size: 12px;
            font-weight: bold;
            color: #777;
        }

        .step.done .step-title,
        .step.active .step-title {
            color: #172554;
        }

        .cancelled {
            background: #fee2e2;
            color: #b91c1c;
            padding: 15px;
            border-radius: 7px;
            margin-top: 20px;
            font-weight: bold;
        }

        .table-wrap {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th { background: #f7f8fb; color: #555; }

        .total-row {
            text-align: right;
            font-size: 21px;
            font-weight: bold;
            color: #159447;
            margin-top: 22px;
        }

        .back-btn {
            display: inline-block;
            background: #172554;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 6px;
        }

        @media(max-width: 600px) {
            .details-grid { grid-template-columns: 1fr; }
            .card { padding: 18px; }
            h1 { font-size: 23px; }

            .step-title { font-size: 10px; }
            .circle { width: 30px; height: 30px; font-size: 12px; }
            .tracking::before { top: 14px; }
        }
    </style>
</head>

<body>

<header>
    <h2 style="color:white;margin:0;">VETRI ENTERPRISES</h2>
    <a href="{{ url('/') }}">Continue Shopping</a>
</header>

<div class="container">

    <div class="card">

        <h1>Order Details</h1>
        <p class="muted">Track your order status and payment.</p>

        <div class="details-grid">

            <div>
                <div class="detail-label">Order Number</div>
                <div class="detail-value">{{ $order->order_number }}</div>
            </div>

            <div>
                <div class="detail-label">Order Date</div>
                <div class="detail-value">
                    {{ $order->created_at->format('d M Y, h:i A') }}
                </div>
            </div>

            <div>
                <div class="detail-label">Customer Name</div>
                <div class="detail-value">{{ $order->customer_name }}</div>
            </div>

            <div>
                <div class="detail-label">Mobile Number</div>
                <div class="detail-value">{{ $order->customer_phone }}</div>
            </div>

            <div>
                <div class="detail-label">Order Status</div>
                <span class="status">
                    {{ ucfirst($order->order_status) }}
                </span>
            </div>

            <div>
                <div class="detail-label">Payment Status</div>
                <span class="status">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>

        </div>

        <hr style="border:0;border-top:1px solid #eee;margin:25px 0;">

        <h2>Order Tracking</h2>
        <p class="muted">Follow your order progress.</p>

        @if($order->order_status === 'cancelled')

            <div class="cancelled">
                This order has been cancelled.
            </div>

        @else

            @php
                $stages = [
                    'pending',
                    'confirmed',
                    'processing',
                    'shipped',
                    'delivered'
                ];

                $currentStage = array_search($order->order_status, $stages);
            @endphp

            <div class="tracking">

                @foreach($stages as $index => $stage)

                    <div class="step
                        {{ $currentStage !== false && $index < $currentStage ? 'done' : '' }}
                        {{ $currentStage !== false && $index === $currentStage ? 'active' : '' }}">

                        <div class="circle">
                            @if($currentStage !== false && $index < $currentStage)
                                ✓
                            @else
                                {{ $index + 1 }}
                            @endif
                        </div>

                        <div class="step-title">
                            @if($stage === 'pending')
                                Order Placed
                            @elseif($stage === 'confirmed')
                                Confirmed
                            @elseif($stage === 'processing')
                                Processing
                            @elseif($stage === 'shipped')
                                Shipped
                            @elseif($stage === 'delivered')
                                Delivered
                            @endif
                        </div>

                    </div>

                @endforeach

            </div>

        @endif

        <p class="muted" style="margin-top:25px;">
            Payment: {{ ucfirst($order->payment_status) }}
        </p>

    </div>

    <div class="card">

        <h2>Ordered Products</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Line Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name_snapshot }}</td>
                            <td>{{ $item->sku_snapshot }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>₹{{ number_format((float)$item->unit_price, 2) }}</td>
                            <td>₹{{ number_format((float)$item->line_total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="total-row">
            Total: ₹{{ number_format((float)$order->grand_total, 2) }}
        </div>

    </div>

    <a href="{{ route('orders.index') }}" class="back-btn">
        ← BACK TO MY ORDERS
    </a>

</div>

</body>
</html>
