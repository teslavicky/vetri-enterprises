
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Price Management - Vetri Enterprises</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        h2 { color: #222; }
        .product-info {
            background: #eef4ff;
            padding: 15px;
            border-radius: 7px;
            margin-bottom: 20px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }
        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button, .back-btn {
            display: inline-block;
            padding: 11px 18px;
            border: 0;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            background: #1769aa;
            margin-top: 15px;
        }
        .delete-btn { background: #dc3545; margin: 0; }
        .success {
            color: #155724;
            background: #d4edda;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .error {
            color: #721c24;
            background: #f8d7da;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th { background: #1769aa; color: white; }
        @media(max-width: 600px) {
            body { padding: 10px; }
            .container { padding: 15px; }
            .form-grid { grid-template-columns: 1fr; }
            table { font-size: 12px; }
            th, td { padding: 7px; }
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Product Price Management</h2>

    <div class="product-info">
        <strong>Product:</strong> {{ $product->name }}<br>
        <strong>SKU:</strong> {{ $product->sku }}
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <h3>Add New Price</h3>

    <form method="POST" action="{{ route('admin.products.prices.store', $product->id) }}">
        @csrf

        <div class="form-grid">

            <div>
                <label>Price Type</label>
                <select name="price_type" required>
                    <option value="">Select Price Type</option>
                    <option value="purchase">Purchase Price</option>
                    <option value="retail">Retail Price</option>
                    <option value="wholesale">Wholesale Price</option>
                </select>
            </div>

            <div>
                <label>Unit Price (₹)</label>
                <input type="number" name="unit_price" step="0.01" min="0" required>
            </div>

            <div>
                <label>Minimum Quantity</label>
                <input type="number" name="min_quantity" value="1" min="1" required>
            </div>

            <div>
                <label>Maximum Quantity (Optional)</label>
                <input type="number" name="max_quantity" min="1">
            </div>

        </div>

        <button type="submit">Add Price</button>
    </form>

    <hr>

    <h3>Existing Product Prices</h3>

    <table>
        <thead>
            <tr>
                <th>Price Type</th>
                <th>Min Qty</th>
                <th>Max Qty</th>
                <th>Unit Price</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($prices as $price)
                <tr>
                    <td>{{ ucfirst($price->price_type) }}</td>
                    <td>{{ $price->min_quantity }}</td>
                    <td>{{ $price->max_quantity ?? 'Unlimited' }}</td>
                    <td>₹{{ number_format($price->unit_price, 2) }}</td>
                    <td>
                        <form method="POST"
                              action="{{ route('admin.product-prices.destroy', $price->id) }}"
                              onsubmit="return confirm('Delete this price?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No prices added yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('admin.products.index') }}" class="back-btn">
        Back to Products
    </a>

</div>

</body>
</html>
