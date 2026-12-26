
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase History - Vetri Enterprises</title>
    <style>
        body { margin:0; font-family:Arial,sans-serif; background:#f3f4f6; color:#1f2937; }
        .container { max-width:1200px; margin:30px auto; padding:20px; }
        .header { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:20px; }
        .card { background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px #0000000d; }
        table { width:100%; border-collapse:collapse; }
        th,td { padding:13px 10px; text-align:left; border-bottom:1px solid #e5e7eb; }
        th { background:#f9fafb; }
        .table-wrap { overflow-x:auto; }
        .btn { display:inline-block; padding:11px 16px; border-radius:7px; text-decoration:none; font-weight:bold; background:#2563eb; color:white; }
        .view { color:#2563eb; text-decoration:none; font-weight:bold; }
        .success { background:#dcfce7; color:#166534; padding:12px; border-radius:7px; margin-bottom:15px; }
        .empty { text-align:center; padding:35px; color:#6b7280; }
        @media(max-width:650px) { .header { align-items:flex-start; flex-direction:column; } }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <h1>Purchase History</h1>
        <a href="{{ route('admin.purchases.create') }}" class="btn">+ New Purchase</a>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Invoice Number</th>
                        <th>Supplier</th>
                        <th>Purchase Date</th>
                        <th>Subtotal</th>
                        <th>GST</th>
                        <th>Grand Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchases as $purchase)
                        <tr>
                            <td>{{ $purchases->firstItem() + $loop->index }}</td>
                            <td>{{ $purchase->invoice_number }}</td>
                            <td>{{ $purchase->supplier->name ?? 'N/A' }}</td>
                            <td>{{ $purchase->purchase_date->format('d-m-Y') }}</td>
                            <td>₹{{ number_format($purchase->subtotal, 2) }}</td>
                            <td>₹{{ number_format($purchase->tax_amount, 2) }}</td>
                            <td><strong>₹{{ number_format($purchase->grand_total, 2) }}</strong></td>
                            <td>{{ ucfirst($purchase->status) }}</td>
                            <td>
                                <a class="view" href="{{ route('admin.purchases.show', $purchase->id) }}">View Invoice</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty">No purchases found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <br>
        {{ $purchases->links() }}
    </div>
</div>
</body>
</html>
