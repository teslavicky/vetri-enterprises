<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Vetri Enterprises Estimate</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #1e40af;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .company-name {
            font-size: 25px;
            font-weight: bold;
            color: #1e40af;
            letter-spacing: 1px;
        }

        .estimate-title {
            font-size: 17px;
            font-weight: bold;
            margin-top: 8px;
            letter-spacing: 2px;
        }

        .details {
            width: 100%;
            margin-bottom: 18px;
        }

        .details td {
            padding: 5px;
            vertical-align: top;
        }

        .section-title {
            background: #eaf0ff;
            padding: 8px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        table.products {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .products th {
            background: #1e40af;
            color: white;
            padding: 7px 3px;
            font-size: 8px;
            border: 1px solid #1e40af;
        }

        .products td {
            border: 1px solid #ccc;
            padding: 7px 3px;
            font-size: 8px;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .summary {
            width: 48%;
            margin-left: auto;
            margin-top: 18px;
            border-collapse: collapse;
        }

        .summary td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .grand-total {
            background: #eaf0ff;
            color: #1e40af;
            font-weight: bold;
            font-size: 12px;
        }

        .terms {
            margin-top: 30px;
            line-height: 1.8;
        }

        .signatures {
            width: 100%;
            margin-top: 65px;
        }

        .signatures td {
            width: 50%;
            text-align: center;
            padding-top: 10px;
        }

        .signature-line {
            border-top: 1px solid #555;
            padding-top: 8px;
            margin: 0 15px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 8px;
            color: #666;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="company-name">VETRI ENTERPRISES</div>
        <div class="estimate-title">ESTIMATE</div>
    </div>

    <table class="details">
        <tr>
            <td width="50%">
                <strong>Estimate Number:</strong>
                {{ $estimateNumber }}<br>

                <strong>Date:</strong>
                {{ $estimateDate->format('d-m-Y') }}<br>

                <strong>Valid Until:</strong>
                {{ $validUntil->format('d-m-Y') }}<br>

                <strong>Status:</strong>
                {{ ucfirst($order->order_status) }}
            </td>

            <td width="50%">
                <div class="section-title">CUSTOMER DETAILS</div>

                <strong>Name:</strong>
                {{ $order->customer_name }}<br>

                <strong>Phone:</strong>
                {{ $order->customer_phone }}<br>

                <strong>Email:</strong>
                {{ $order->customer_email ?: 'N/A' }}<br>

                <strong>GSTIN:</strong>
                {{ $order->billing_gstin ?: 'N/A' }}<br>

                <strong>Address:</strong>
                {{ $order->billing_address }}
            </td>
        </tr>
    </table>

    <div class="section-title">PRODUCT DETAILS</div>

    <table class="products">
        <thead>
            <tr>
                <th width="5%">S.No</th>
                <th width="24%">Product</th>
                <th width="11%">HSN Code</th>
                <th width="7%">Qty</th>
                <th width="12%">Rate (₹)</th>
                <th width="16%">Before Tax (₹)</th>
                <th width="9%">GST %</th>
                <th width="16%">Total (₹)</th>
            </tr>
        </thead>

        <tbody>
            @foreach($order->items as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td>{{ $item->product_name_snapshot }}</td>

                    <td class="center">
                        {{ $item->hsn_code ?: '-' }}
                    </td>

                    <td class="center">
                        {{ $item->quantity }}
                    </td>

                    <td class="right">
                        {{ number_format((float)$item->unit_price, 2) }}
                    </td>

                    <td class="right">
                        {{ number_format(
                            (float)$item->line_total - (float)$item->tax_amount,
                            2
                        ) }}
                    </td>

                    <td class="center">
                        {{ number_format((float)$item->gst_rate, 2) }}%
                    </td>

                    <td class="right">
                        {{ number_format((float)$item->line_total, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td>Before Tax Amount</td>
            <td class="right">
                ₹ {{ number_format((float)$order->subtotal, 2) }}
            </td>
        </tr>

        <tr>
            <td>Tax Amount (GST)</td>
            <td class="right">
                ₹ {{ number_format((float)$order->tax_total, 2) }}
            </td>
        </tr>

        <tr class="grand-total">
            <td>GRAND TOTAL</td>
            <td class="right">
                ₹ {{ number_format((float)$order->grand_total, 2) }}
            </td>
        </tr>
    </table>

    <div class="terms">
        <strong>TERMS & CONDITIONS</strong><br>
        1. This estimate is valid for 7 days from the estimate date.<br>
        2. Prices are subject to the validity mentioned above.<br>
        3. GST is calculated as shown in the product details.<br>
        4. This document is an estimate and not a tax invoice.
    </div>

    <table class="signatures">
        <tr>
            <td>
                <div class="signature-line">
                    Customer Signature
                </div>
            </td>

            <td>
                <div class="signature-line">
                    Authorized Signature
                    <br><br>
                    VETRI ENTERPRISES
                </div>
            </td>
        </tr>
    </table>

    <div class="footer">
        VETRI ENTERPRISES | ESTIMATE
    </div>

</body>
</html>
