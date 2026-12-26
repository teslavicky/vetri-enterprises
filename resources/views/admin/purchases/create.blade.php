
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Purchase - Vetri Enterprises</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; color: #1f2937; }
        .container { max-width: 1100px; margin: 30px auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
        h1 { margin: 0; font-size: 25px; }
        .card { background: white; padding: 22px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 2px 8px #0000000d; }
        .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        label { display: block; font-weight: bold; margin-bottom: 7px; }
        input, select, textarea { width: 100%; padding: 11px; border: 1px solid #d1d5db; border-radius: 7px; font-size: 14px; }
        textarea { min-height: 75px; }
        table { width: 100%; border-collapse: collapse; min-width: 650px; }
        th, td { padding: 10px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        th { background: #f9fafb; }
        .table-wrap { overflow-x: auto; }
        button, .btn { border: 0; padding: 11px 16px; border-radius: 7px; cursor: pointer; text-decoration: none; font-weight: bold; }
        .primary { background: #2563eb; color: white; }
        .secondary { background: #e5e7eb; color: #111827; }
        .danger { background: #fee2e2; color: #b91c1c; }
        .totals { max-width: 360px; margin-left: auto; line-height: 2; }
        .grand { font-size: 21px; font-weight: bold; border-top: 1px solid #ddd; padding-top: 8px; }
        .actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px; }
        .error { color: #b91c1c; margin-bottom: 15px; }
        @media(max-width: 650px) { .grid { grid-template-columns: 1fr; } .header { align-items: flex-start; flex-direction: column; } }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <h1>New Purchase Entry</h1>
        <a class="btn secondary" href="{{ route('admin.purchases.index') }}">Purchase List</a>
    </div>

    @if ($errors->any())
        <div class="card error">
            <strong>Please correct these errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.purchases.store') }}">
        @csrf

        <div class="card">
            <h3>Invoice Details</h3>
            <div class="grid">
                <div>
                    <label>Supplier *</label>
                    <select name="supplier_id" required>
                        <option value="">Select Supplier</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                                {{ $supplier->name }} ({{ $supplier->supplier_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Invoice Number *</label>
                    <input type="text" name="invoice_number" value="{{ old('invoice_number') }}" required>
                </div>

                <div>
                    <label>Purchase Date *</label>
                    <input type="date" name="purchase_date" value="{{ old('purchase_date', date('Y-m-d')) }}" required>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>Purchase Products</h3>

            <div class="table-wrap">
                <table id="itemsTable">
                    <thead>
                        <tr>
                            <th style="width:35%">Product</th>
                            <th>Quantity</th>
                            <th>Purchase Price</th>
                            <th>GST %</th>
                            <th>Line Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody">
                        <tr>
                            <td>
                                <select name="items[0][product_id]" class="product" required>
                                    <option value="">Select Product</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" data-gst="{{ $product->gst_rate }}">
                                            {{ $product->name }} ({{ $product->sku }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="number" name="items[0][quantity]" class="qty" min="1" step="1" value="1" required></td>
                            <td><input type="number" name="items[0][purchase_price]" class="price" min="0" step="0.01" value="0" required></td>
                            <td><input type="number" class="gst" value="0" readonly></td>
                            <td class="lineTotal">₹0.00</td>
                            <td><button type="button" class="danger removeRow">Remove</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <br>
            <button type="button" class="secondary" id="addRow">+ Add Product</button>
        </div>

        <div class="card">
            <div class="totals">
                <div>Subtotal: <strong id="subtotal">₹0.00</strong></div>
                <div>GST: <strong id="taxTotal">₹0.00</strong></div>
                <div class="grand">Grand Total: <span id="grandTotal">₹0.00</span></div>
            </div>
            <br>
            <label>Notes</label>
            <textarea name="notes">{{ old('notes') }}</textarea>

            <div class="actions">
                <a href="{{ route('admin.purchases.index') }}" class="btn secondary">Cancel</a>
                <button type="submit" class="primary">Save Purchase & Update Stock</button>
            </div>
        </div>
    </form>
</div>

<script>
let rowIndex = 1;

function calculateTotals() {
    let subtotal = 0;
    let taxTotal = 0;

    document.querySelectorAll('#itemsBody tr').forEach(row => {
        const qty = Number(row.querySelector('.qty').value) || 0;
        const price = Number(row.querySelector('.price').value) || 0;
        const gst = Number(row.querySelector('.gst').value) || 0;

        const base = qty * price;
        const tax = Math.round(base * gst) / 100;
        const total = base + tax;

        subtotal += base;
        taxTotal += tax;

        row.querySelector('.lineTotal').textContent =
            '₹' + total.toFixed(2);
    });

    document.getElementById('subtotal').textContent = '₹' + subtotal.toFixed(2);
    document.getElementById('taxTotal').textContent = '₹' + taxTotal.toFixed(2);
    document.getElementById('grandTotal').textContent =
        '₹' + (subtotal + taxTotal).toFixed(2);
}

function updateProduct(row) {
    const selected = row.querySelector('.product').selectedOptions[0];
    row.querySelector('.gst').value = selected.dataset.gst || 0;
    calculateTotals();
}

document.getElementById('addRow').addEventListener('click', function () {
    const firstRow = document.querySelector('#itemsBody tr');
    const newRow = firstRow.cloneNode(true);

    newRow.querySelectorAll('select, input').forEach(input => {
        input.name = input.name.replace(/\[\d+\]/, '[' + rowIndex + ']');
        if (input.classList.contains('qty')) input.value = 1;
        else if (input.classList.contains('price')) input.value = 0;
        else if (input.classList.contains('gst')) input.value = 0;
        else input.selectedIndex = 0;
    });

    newRow.querySelector('.lineTotal').textContent = '₹0.00';
    document.getElementById('itemsBody').appendChild(newRow);
    rowIndex++;
    calculateTotals();
});

document.getElementById('itemsBody').addEventListener('input', function (event) {
    if (event.target.matches('.qty, .price')) calculateTotals();
});

document.getElementById('itemsBody').addEventListener('change', function (event) {
    if (event.target.matches('.product')) {
        updateProduct(event.target.closest('tr'));
    }
});

document.getElementById('itemsBody').addEventListener('click', function (event) {
    if (event.target.matches('.removeRow')) {
        const rows = document.querySelectorAll('#itemsBody tr');
        if (rows.length > 1) {
            event.target.closest('tr').remove();
            calculateTotals();
        }
    }
});

calculateTotals();
</script>
</body>
</html>
