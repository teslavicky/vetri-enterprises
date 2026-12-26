
@extends('layouts.admin')

@section('content')
<div class="container" style="max-width:1100px;margin:auto;padding:20px;">

    <h2>Purchase Return Entry</h2>
    <a href="{{ route('admin.purchase-returns.index') }}">← Return History</a>

    @if ($errors->any())
        <div style="color:red;margin:15px 0;">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.purchase-returns.store') }}">
        @csrf

        <p>
            <label>Purchase Invoice</label><br>
            <select name="purchase_id" id="purchase_id" required style="width:100%;padding:12px;">
                <option value="">Select Purchase Invoice</option>
                @foreach ($purchases as $purchase)
                    <option value="{{ $purchase->id }}">
                        {{ $purchase->invoice_number }} - {{ $purchase->supplier->name ?? 'Supplier' }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Return Number</label><br>
            <input type="text" name="return_number"
                value="{{ old('return_number', 'PR-' . date('Ymd-His')) }}" required>
        </p>

        <p>
            <label>Return Date</label><br>
            <input type="date" name="return_date"
                value="{{ old('return_date', date('Y-m-d')) }}" required>
        </p>

        <h3>Purchase Products</h3>
        <div id="product-list">Select a purchase invoice.</div>

        <p>
            <label>Return Reason</label><br>
            <textarea name="reason" rows="3" style="width:100%;">{{ old('reason') }}</textarea>
        </p>

        <button type="submit" style="padding:12px 25px;background:green;color:white;">
            Save Purchase Return
        </button>
    </form>
</div>

<script>
const purchases = {!! $purchases->toJson() !!};

const purchaseSelect = document.getElementById('purchase_id');
const productList = document.getElementById('product-list');

purchaseSelect.addEventListener('change', function () {
    const purchase = purchases.find(p => String(p.id) === String(this.value));

    productList.innerHTML = '';

    if (!purchase || !purchase.items || purchase.items.length === 0) {
        productList.innerHTML = '<p>No products found.</p>';
        return;
    }

    let html = `
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Purchased Qty</th>
                    <th>Purchase Price</th>
                    <th>GST %</th>
                    <th>Return Qty</th>
                </tr>
            </thead>
            <tbody>
    `;

    purchase.items.forEach((item, index) => {
        const productName = item.product ? item.product.name : 'Product';

        html += `
            <tr>
                <td>${escapeHtml(productName)}</td>
                <td>${item.quantity}</td>
                <td>₹${Number(item.purchase_price).toFixed(2)}</td>
                <td>${item.gst_rate}%</td>
                <td>
                    <input type="hidden"
                        name="items[${index}][purchase_item_id]"
                        value="${item.id}">

                    <input type="number"
                        name="items[${index}][quantity]"
                        min="0"
                        max="${item.quantity}"
                        step="1"
                        value="0"
                        style="width:90px;">
                </td>
            </tr>
        `;
    });

    html += '</tbody></table>';
    productList.innerHTML = html;
});

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, function (char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];
    });
}
</script>
@endsection
