
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful | Vetri Enterprises</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #222;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .success-card {
            background: #fff;
            width: 100%;
            max-width: 520px;
            padding: 40px 28px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .success-icon {
            width: 75px;
            height: 75px;
            background: #e5f8ec;
            color: #159447;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            margin: 0 auto 20px;
        }

        h1 {
            color: #159447;
            font-size: 27px;
            margin-bottom: 12px;
        }

        .message {
            color: #666;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .order-details {
            background: #f7f9fc;
            padding: 20px;
            border-radius: 10px;
            text-align: left;
            margin-bottom: 25px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #e5e5e5;
            font-size: 14px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .amount {
            color: #159447;
            font-size: 19px;
        }

        .home-btn {
            display: inline-block;
            width: 100%;
            background: #ff7a00;
            color: white;
            padding: 15px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .home-btn:hover {
            background: #e66d00;
        }

        .brand {
            margin-top: 22px;
            color: #888;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="success-card">

        <div class="success-icon">✓</div>

        <h1>Order Placed Successfully!</h1>

        <p class="message">
            Thank you for shopping with Vetri Enterprises.
            Your order has been received successfully.
        </p>

        <div class="order-details">

            <div class="detail-row">
                <span>Order Number</span>
                <strong>{{ $order->order_number }}</strong>
            </div>

            <div class="detail-row">
                <span>Customer Name</span>
                <strong>{{ $order->customer_name }}</strong>
            </div>

            <div class="detail-row">
                <span>Order Status</span>
                <strong>{{ ucfirst($order->order_status) }}</strong>
            </div>

            <div class="detail-row">
                <span>Payment Status</span>
                <strong>{{ ucfirst($order->payment_status) }}</strong>
            </div>

            <div class="detail-row">
                <span>Total Amount</span>
                <strong class="amount">
                    ₹{{ number_format((float) $order->grand_total, 2) }}
                </strong>
            </div>

        </div>

        <a href="{{ url('/') }}" class="home-btn">
            CONTINUE SHOPPING →
        </a>

        <p class="brand">© {{ date('Y') }} Vetri Enterprises. All Rights Reserved.</p>

    </div>

</body>
</html>
