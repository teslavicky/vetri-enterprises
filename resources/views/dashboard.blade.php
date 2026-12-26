
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Dashboard | Vetri Enterprises</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            color: #222;
        }

        header {
            background: #172554;
            color: white;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 21px;
            font-weight: bold;
        }

        .header-links {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .header-links a,
        .logout-btn {
            color: white;
            text-decoration: none;
            background: #f97316;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 18px;
        }

        .welcome {
            margin-bottom: 28px;
        }

        .welcome h1 {
            font-size: 28px;
            margin-bottom: 9px;
            color: #172554;
        }

        .welcome p {
            color: #777;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            border-left: 5px solid #f97316;
        }

        .stat-card h3 {
            color: #777;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #172554;
        }

        .quick-links {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .quick-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            text-decoration: none;
            color: #222;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            transition: .2s;
        }

        .quick-card:hover {
            transform: translateY(-3px);
        }

        .quick-card h3 {
            color: #172554;
            margin-bottom: 9px;
        }

        .quick-card p {
            color: #777;
            font-size: 14px;
        }

        .section {
            background: white;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            margin-bottom: 30px;
        }

        .section h2 {
            color: #172554;
            margin-bottom: 20px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th, td {
            padding: 15px 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #f7f8fb;
            color: #555;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            background: #fff3cd;
            color: #856404;
            border-radius: 20px;
            font-size: 12px;
        }

        .view-btn {
            color: #172554;
            font-weight: bold;
            text-decoration: none;
        }

        .document-type {
            display: inline-block;
            padding: 6px 10px;
            background: #e8efff;
            color: #172554;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .document-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .document-btn {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            color: white;
            background: #172554;
        }

        .download-btn {
            background: #f97316;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 25px;
        }

        .document-note {
            color: #777;
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 18px;
        }

        footer {
            text-align: center;
            color: #888;
            font-size: 13px;
            padding: 30px 15px;
        }

        @media(max-width: 700px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .quick-links {
                grid-template-columns: 1fr;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .section {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<header>

    <div class="logo">VETRI ENTERPRISES</div>

    <div class="header-links">

        <a href="{{ url('/') }}">Home</a>

        <a href="{{ route('orders.index') }}">My Orders</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>

    </div>

</header>

<div class="container">

    <div class="welcome">
        <h1>Welcome, {{ Auth::user()->name }}!</h1>
        <p>Welcome to your Vetri Enterprises customer dashboard.</p>
    </div>

    <!-- Statistics -->

    <div class="stats">

        <div class="stat-card">
            <h3>Total Orders</h3>
            <div class="number">{{ $totalOrders }}</div>
        </div>

        <div class="stat-card">
            <h3>Pending Orders</h3>
            <div class="number">{{ $pendingOrders }}</div>
        </div>

        <div class="stat-card">
            <h3>Completed Orders</h3>
            <div class="number">{{ $completedOrders }}</div>
        </div>

    </div>

    <!-- Quick Links -->

    <div class="quick-links">

        <a href="{{ route('orders.index') }}" class="quick-card">
            <h3>My Orders</h3>
            <p>View your previous orders and order details.</p>
        </a>

        <a href="{{ route('profile.edit') }}" class="quick-card">
            <h3>My Profile</h3>
            <p>View and update your customer account details.</p>
        </a>

    </div>

    <!-- My Invoice Documents -->

    <div class="section">

        <h2>My Invoice Documents</h2>

        <p class="document-note">
            View and download your invoices, estimates and GST bills.
        </p>

        @if(isset($invoiceDocuments) && $invoiceDocuments->count() > 0)

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Invoice Number</th>
                            <th>Document Type</th>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($invoiceDocuments as $document)

                            <tr>

                                <td>
                                    <strong>{{ $document->invoice_number }}</strong>
                                </td>

                                <td>
                                    <span class="document-type">
                                        @if($document->document_type === 'sales_invoice')
                                            Sales Invoice
                                        @elseif($document->document_type === 'estimate')
                                            Estimate
                                        @elseif($document->document_type === 'gst_bill')
                                            GST Bill
                                        @else
                                            {{ ucfirst(str_replace('_', ' ', $document->document_type)) }}
                                        @endif
                                    </span>
                                </td>

                                <td>
                                    {{ $document->title ?: 'PDF Document' }}
                                </td>

                                <td>
                                    {{ $document->document_date
                                        ? $document->document_date->format('d M Y')
                                        : $document->created_at->format('d M Y') }}
                                </td>

                                <td>

                                    <div class="document-actions">

                                        <a
                                            href="{{ route('customer.invoices.view', $document->id) }}"
                                            target="_blank"
                                            class="document-btn"
                                        >
                                            View PDF
                                        </a>

                                        <a
                                            href="{{ route('customer.invoices.download', $document->id) }}"
                                            class="document-btn download-btn"
                                        >
                                            Download
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty">
                No invoice documents available yet.
                <br><br>
                Your invoices, estimates and GST bills will appear here after upload by Vetri Enterprises.
            </div>

        @endif

    </div>

    <!-- Recent Orders -->

    <div class="section">

        <h2>Recent Orders</h2>

        @if($recentOrders->count() > 0)

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Order Number</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($recentOrders as $order)

                            <tr>

                                <td>{{ $order->order_number }}</td>

                                <td>
                                    {{ $order->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    ₹{{ number_format((float)$order->grand_total, 2) }}
                                </td>

                                <td>
                                    <span class="status">
                                        {{ ucfirst($order->order_status) }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('orders.show', $order->id) }}"
                                       class="view-btn">
                                        View
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty">
                No orders found. Start shopping today!
                <br><br>
                <a href="{{ url('/') }}">Continue Shopping</a>
            </div>

        @endif

    </div>

</div>

<footer>
    © {{ date('Y') }} Vetri Enterprises. All Rights Reserved.
</footer>

</body>
</html>
