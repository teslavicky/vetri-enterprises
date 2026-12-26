
@extends('layouts.admin')

@section('content')
<div class="invoice-wrapper">

    <div class="toolbar">
        <a href="{{ route('admin.purchase-returns.index') }}" class="back-btn">← Back</a>
        <button onclick="window.print()" class="print-btn">Print Invoice</button>
    </div>

    <div class="invoice">

        <div class="header">
            <div>
                <h1>VETRI ENTERPRISES</h1>
                <p>Wholesale & Retail</p>
                <p>Electricals | Lights | CP Fittings & Accessories</p>
            </div>
            <div class="invoice-title">
                <h2>PURCHASE RETURN</h2>
                <p>Debit / Return Note</p>
            </div>
        </div>

        <hr>

        <div class="details">
            <div>
                <h3>Return Details</h3>
                <p><strong>Return No:</strong> {{ $purchaseReturn->return_number }}</p>
                <p><strong>Return Date:</strong> {{ $purchaseReturn->return_date->format('d-m-Y') }}</p>
                <p><strong>Status:</strong> {{ ucfirst($purchaseReturn->status) }}</p>
            </div>

            <div>
                <h3>Supplier Details</h3>
                <p><strong>Supplier:</strong> {{ $purchaseReturn->supplier->name ?? '-' }}</p>
                <p><strong>Original Invoice:</strong> {{ $purchaseReturn->purchase->invoice_number ?? '-' }}</p>
                <p><strong>Purchase Date:</strong>
                    {{ $purchaseReturn->purchase?->purchase_date?->format('d-m-Y') ?? '-' }}
                </p>
            </div>
        </div>

        <h3 class="section-title">Returned Product Details</h3>

        <table>
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Product Description</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>GST %</th>
                    <th>Tax Amount</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchaseReturn->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->product->name ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₹{{ number_format($item->purchase_price, 2) }}</td>
                    <td>{{ number_format($item->gst_rate, 2) }}%</td>
                    <td>₹{{ number_format($item->tax_amount, 2) }}</td>
                    <td>₹{{ number_format($item->line_total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <p>Subtotal: <strong>₹{{ number_format($purchaseReturn->subtotal, 2) }}</strong></p>
            <p>GST Amount: <strong>₹{{ number_format($purchaseReturn->tax_amount, 2) }}</strong></p>
            <h2>Grand Total: ₹{{ number_format($purchaseReturn->grand_total, 2) }}</h2>
        </div>

        <div class="reason">
            <strong>Return Reason:</strong>
            {{ $purchaseReturn->reason ?? 'Not specified' }}
        </div>

        <div class="signatures">
            <div>Supplier Signature</div>
            <div>Authorized Signature</div>
        </div>

        <div class="footer">
            <strong>VETRI ENTERPRISES</strong>
            <p>Thank you for your business!</p>
        </div>

    </div>
</div>

<style>
.invoice-wrapper {
    max-width: 1100px;
    margin: auto;
    padding: 20px;
    font-family: Arial, sans-serif;
    color: #222;
}
.toolbar {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}
.back-btn, .print-btn {
    padding: 11px 20px;
    text-decoration: none;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    color: white;
    background: #333;
}
.print-btn {
    background: #198754;
}
.invoice {
    background: white;
    padding: 35px;
    border: 1px solid #ddd;
}
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}
.header h1 {
    color: #e87516;
    margin: 0 0 8px;
    font-size: 28px;
}
.header p {
    margin: 5px 0;
    color: #555;
}
.invoice-title {
    text-align: right;
}
.invoice-title h2 {
    color: #e87516;
    font-size: 22px;
}
.details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin: 25px 0;
    padding: 15px;
    background: #f8f8f8;
}
.details h3, .section-title {
    color: #e87516;
}
.details p {
    margin: 8px 0;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    border: 1px solid #ccc;
    padding: 11px 8px;
    text-align: center;
    font-size: 13px;
}
th {
    background: #333;
    color: white;
}
td:nth-child(2) {
    text-align: left;
}
.summary {
    margin-top: 25px;
    text-align: right;
}
.summary p {
    margin: 8px 0;
}
.summary h2 {
    color: #e87516;
}
.reason {
    margin-top: 25px;
    padding: 15px;
    background: #f8f8f8;
}
.signatures {
    display: flex;
    justify-content: space-between;
    margin-top: 70px;
}
.signatures div {
    width: 180px;
    padding-top: 10px;
    border-top: 1px solid #333;
    text-align: center;
}
.footer {
    text-align: center;
    margin-top: 45px;
    border-top: 1px solid #ddd;
    padding-top: 15px;
}
@media print {
    @page {
        size: A4;
        margin: 12mm;
    }
    body {
        background: white !important;
    }
    .toolbar {
        display: none !important;
    }
    .invoice-wrapper {
        padding: 0;
        max-width: none;
    }
    .invoice {
        border: none;
        padding: 0;
    }
    th {
        background: #333 !important;
        color: white !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}
</style>
@endsection
