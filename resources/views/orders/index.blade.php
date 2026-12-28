<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | Vetri Enterprises</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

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
            gap: 15px;
        }

        header h2 { font-size: 22px; }

        header a {
            color: white;
            text-decoration: none;
            background: #f97316;
            padding: 11px 18px;
            border-radius: 6px;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 18px;
        }

        .page-title { margin-bottom: 22px; }
        .page-title h1 { font-size: 28px; margin-bottom: 8px; }
        .page-title p { color: #777; }

        .filter-card {
            background: white;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto auto;
            gap: 12px;
            align-items: end;
        }

        .field label {
            display: block;
            font-size: 13px;
            color: #555;
            margin-bottom: 7px;
            font-weight: bold;
        }

        .field input, .field select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: white;
            font-size: 14px;
        }

        .filter-btn, .reset-btn {
            display: inline-block;
            padding: 12px 17px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            text-align: center;
            font-size: 14px;
        }

        .filter-btn {
            background: #172554;
            color: white;
        }

        .reset-btn {
            background: #eee;
            color: #333;
        }

        .order-card {
            background: white;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 18px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .order-top {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 18px;
        }

        .order-number {
            color: #172554;
            font-weight: bold;
            font-size: 17px;
        }

        .order-date {
            color: #777;
            font-size: 13px;
            margin-top: 7px;
        }

        .status {
            display: inline-block;
            background: #e8efff;
            color: #172554;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .payment {
            display: inline-block;
            background: #fff3cd;
            color: #856404;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 7px;
        }

        .paid {
            background: #dcfce7;
            color: #166534;
        }

        .order-bottom {
            border-top: 1px solid #eee;
            padding-top: 17px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .total {
            font-size: 20px;
            font-weight: bold;
            color: #159447;
        }

        .order-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .view-btn {
            background: #172554;
            color: white;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 6px;
        }

        .estimate-btn {
            background: #16a34a;
            color: white;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 6px;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 55px 20px;
            text-align: center;
            border-radius: 10px;
        }

        .empty h2 { margin-bottom: 12px; }

        .empty p {
            color: #777;
            margin-bottom: 22px;
        }

        .shop-btn {
            display: inline-block;
            background: #f97316;
            color: white;
            padding: 13px 22px;
            text-decoration: none;
            border-radius: 6px;
        }

        .pagination { margin-top: 20px; }

        @media(max-width: 850px) {
            .filter-form {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 600px) {
            .container { margin-top: 22px; }
            .page-title h1 { font-size: 24px; }
            .order-card { padding: 16px; }
            .filter-form { grid-template-columns: 1fr; }
            .order-actions { width: 100%; }
            .order-actions a {
                flex: 1;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>VETRI ENTERPRISES</h2>
    <a href="{{ url('/') }}">Continue Shopping</a>
</header>

<div class="container">

    <div class="page-title">
        <h1>My Orders</h1>
        <p>View and track your previous orders.</p>
    </div>

    <!-- Search and Filters -->
    <div class="filter-card">

        <form method="GET" action="{{ route('orders.index') }}" class="filter-form">

            <div class="field">
                <label>Search Order Number</label>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Enter order number"
                >
            </div>

            <div class="field">
                <label>Order Status</label>
                <select name="status">
                    <option value="">All Orders</option>
                    @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                        <option value="{{ $status }}"
                            {{ request('status') === $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Payment Status</label>
                <select name="payment_status">
                    <option value="">All Payments</option>
                    @foreach(['pending', 'unpaid', 'paid', 'failed', 'refunded'] as $payment)
                        <option value="{{ $payment }}"
                            {{ request('payment_status') === $payment ? 'selected' : '' }}>
                            {{ ucfirst($payment) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="filter-btn">Search / Filter</button>

            <a href="{{ route('orders.index') }}" class="reset-btn">Reset</a>

        </form>
    </div>

    @forelse($orders as $order)

        <div class="order-card">

            <div class="order-top">

                <div>
                    <div class="order-number">
                        Order #{{ $order->order_number }}
                    </div>

                    <div class="order-date">
                        Ordered on {{ $order->created_at->format('d M Y, h:i A') }}
                    </div>
                </div>

                <div>
                    <span class="status">
                        {{ ucfirst($order->order_status) }}
                    </span>
                    <br>
                    <span class="payment {{ $order->payment_status === 'paid' ? 'paid' : '' }}">
                        Payment: {{ ucfirst($order->payment_status) }}
                    </span>
                </div>

            </div>

            <div class="order-bottom">

                <div>
                    <div style="color:#777;font-size:13px;">Total Amount</div>

                    <div class="total">
                        ₹{{ number_format((float)$order->grand_total, 2) }}
                    </div>
                </div>

                <div class="order-actions">

                    <a href="{{ route('orders.show', $order->id) }}" class="view-btn">
                        VIEW DETAILS →
                    </a>

                    <a href="{{ route('customer.orders.estimate', $order->id) }}"
                       class="estimate-btn">
                        DOWNLOAD ESTIMATE PDF
                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="empty">
            <h2>No Orders Found</h2>
            <p>No orders match your search or filter.</p>

            <a href="{{ url('/') }}" class="shop-btn">
                START SHOPPING →
            </a>
        </div>

    @endforelse

    <div class="pagination">
        {{ $orders->links() }}
    </div>

</div>

</body>
</html>
