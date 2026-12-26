
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - Vetri Enterprises</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            overflow-x: auto;
        }

        h2 { color: #1e293b; }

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

        th {
            background: #1e293b;
            color: white;
        }

        input {
            width: 85px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 9px 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin-top: 15px;
            border-radius: 5px;
        }

        .low-stock {
            color: #dc2626;
            font-weight: bold;
        }

        .normal-stock {
            color: #16a34a;
            font-weight: bold;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 15px;
        }

        @media(max-width: 600px) {
            body { padding: 10px; }
            .container { padding: 12px; }
            table { font-size: 12px; }
            th, td { padding: 7px; }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>VETRI ENTERPRISES - INVENTORY MANAGEMENT</h2>

    <a class="back-link" href="{{ route('admin.dashboard') }}">
        ← Back to Dashboard
    </a>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="success" style="background:#fee2e2;color:#991b1b;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>SKU</th>
                <th>Stock Quantity</th>
                <th>Reserved</th>
                <th>Available Stock</th>
                <th>Low Stock Limit</th>
                <th>Update Stock</th>
            </tr>
        </thead>

        <tbody>
        @forelse($products as $product)

            @php
                $stock = $product->inventory;
                $quantity = $stock ? $stock->stock_quantity : 0;
                $reserved = $stock ? $stock->reserved_quantity : 0;
                $available = $quantity - $reserved;
                $threshold = $stock ? $stock->low_stock_threshold : 5;
            @endphp

            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->sku }}</td>
                <td>{{ $quantity }}</td>
                <td>{{ $reserved }}</td>

                <td class="{{ $available <= $threshold ? 'low-stock' : 'normal-stock' }}">
                    {{ $available }}
                    @if($available <= $threshold)
                        (LOW STOCK)
                    @endif
                </td>

                <td>{{ $threshold }}</td>

                <td>
                    <form method="POST"
                          action="{{ route('admin.inventory.update', $product->id) }}">

                        @csrf
                        @method('PUT')

                        <input type="number"
                               name="stock_quantity"
                               min="0"
                               value="{{ $quantity }}"
                               required>

                        <input type="number"
                               name="low_stock_threshold"
                               min="0"
                               value="{{ $threshold }}"
                               required>

                        <button type="submit">UPDATE</button>
                    </form>
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="8">No products found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <br>

    {{ $products->links() }}

</div>

</body>
</html>
