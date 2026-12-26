
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Invoice - Vetri Enterprises</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; color: #222; margin: 0; padding: 25px; }
        .container { max-width: 950px; margin: auto; }
        .invoice { background: white; padding: 35px; border-radius: 10px; }
        .header { display: flex; justify-content: space-between; gap: 20px; border-bottom: 2px solid #222; padding-bottom: 20px; }
        h1 { margin: 0 0 8px; }
        .muted { color: #666; }
        .details { display: flex; justify-content: space-between; gap: 20px; margin: 25px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px 8px; text-align: left; }
        th { background: #f3f4f6; }
        .totals { width: 320px; margin-left: auto; margin-top: 20px; }
        .total-row { display: flex; justify-content: space-between; padding: 8px; }
        .grand { border-top: 2px solid #222; font-size: 19px; font-weight: bold; }
        .actions { display: flex; gap: 10px; margin-bottom: 20px; }
        .btn { padding: 11px 18px; background: #2563eb; color: white; text-decoration: none; border: 0; border-radius: 6px; cursor: pointer; }
        @media print {
            body { background: white; padding: 0; }
            .container { max-width: none; }
            .invoice { padding: 10px; }
            .actions { display: none; }
        }
        @media(max-width:600px) {
            .header, .details { flex-direction: column; }
            .invoice { padding: 15px; }
            .totals { width: 100%; }
        }
    </style>
</head>
<body>
<div class="container">

    <div class="actions">
        <a href="{{ route('admin.purchases.index') }}" class="btn">Back</a>
        <button onclick="window.print()" class="btn">Print Invoice</button>
    </div>

    <div class="invoice">

        <div class="header">
            <div>
                <h1>VETRI ENTERPRISES</h1>
                <div class="muted">Purchase Invoice</div>
            </div>
            <div>
                <strong>Invoice No:</strong> {{ $purchase->invoice_number }}<br>
                <strong>Date:</strong> {{ $purchase->purchase_date->format('d-m-Y') }}
            </div>
        </div>

        <div class="details">
            <div>
                <strong>Supplier Details</strong><br><br>
                {{ $purchase->supplier->name ?? 'N/A' }}
            </div>
            <div>
                <strong>Purchase Status</strong><br><br>
                {{ ucfirst($purchase->status) }}
            </div>
        </div>

        <h3>Product Details</h3>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>GST %</th>
                    <th>Tax</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchase->items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->product->name ?? 'N/A' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>₹{{ number_format($item->purchase_price, 2) }}</td>
                        <td>{{ $item->gst_rate }}%</td>
                        <td>₹{{ number_format($item->tax_amount, 2) }}</td>
                        <td>₹{{ number_format($item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div class="total-row">
                <span>Subtotal</span>
                <strong>₹{{ number_format($purchase->subtotal, 2) }}</strong>
            </div>
            <div class="total-row">
                <span>GST</span>
                <strong>₹{{ number_format($purchase->tax_amount, 2) }}</strong>
            </div>
            <div class="total-row grand">
                <span>Grand Total</span>
                <span>₹{{ number_format($purchase->grand_total, 2) }}</span>
            </div>
        </div>

        @if($purchase->notes)
            <p><strong>Notes:</strong> {{ $purchase->notes }}</p>
        @endif

        <p style="text-align:center;margin-top:45px;">
            Thank you - Vetri Enterprises
        </p>

    </div>
</div>
</body>
</html>
