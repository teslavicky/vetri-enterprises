
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vetri Enterprises - Products</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            overflow-x: auto;
        }
        h2 { color: #1e293b; }
        .back-btn, .add-btn, .edit-btn, .delete-btn, .price-btn {
            display: inline-block;
            padding: 10px 15px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }
        .back-btn {
            background: #f07818;
            padding: 12px 20px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .back-btn:hover { background: #d65f08; }
        .add-btn { background: #2563eb; }
        .add-btn:hover { background: #1d4ed8; }
        .edit-btn { background: #16a34a; }
        .price-btn { background: #7c3aed; }
        .delete-btn { background: #dc2626; }
        .edit-btn:hover { background: #15803d; }
        .price-btn:hover { background: #6d28d9; }
        .delete-btn:hover { background: #b91c1c; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            background: white;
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
        .product-image {
            width: 75px;
            height: 75px;
            object-fit: contain;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .no-image {
            color: #888;
            font-size: 12px;
        }
        .action-buttons {
            display: flex;
            gap: 7px;
            align-items: center;
            flex-wrap: wrap;
        }
        .action-buttons form { margin: 0; }
        .status-active {
            color: #15803d;
            font-weight: bold;
        }
        .status-inactive {
            color: #dc2626;
            font-weight: bold;
        }
        .stock-quantity {
            font-weight: bold;
            color: #1e293b;
        }
        @media(max-width: 600px) {
            body { padding: 10px; }
            .container { padding: 12px; }
        }
    </style>
</head>

<body>
<div class="container">

    <h2>VETRI ENTERPRISES - PRODUCT MANAGEMENT</h2>

    <a href="{{ route('admin.dashboard') }}" class="back-btn">
        ← Back to Dashboard
    </a>

    <br><br>

    <a href="{{ route('admin.products.create') }}" class="add-btn">
        + Add New Product
    </a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>SKU</th>
                <th>Product Name</th>
                <th>GST</th>
                <th>Unit</th>
                <th>Stock Quantity</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>

                    <td>
                        @if($product->images->isNotEmpty())
                            <img
                                src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                alt="{{ $product->name }}"
                                class="product-image"
                            >
                        @else
                            <span class="no-image">No Image</span>
                        @endif
                    </td>

                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->gst_rate }}%</td>
                    <td>{{ $product->unit }}</td>

                    <td class="stock-quantity">
                        {{ $product->inventory?->stock_quantity ?? 0 }}
                    </td>

                    <td>
                        @if($product->is_active)
                            <span class="status-active">Active</span>
                        @else
                            <span class="status-inactive">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <div class="action-buttons">

                            <a href="{{ route('admin.products.edit', $product->id) }}"
                               class="edit-btn">EDIT</a>

                            <a href="{{ route('admin.products.prices.index', $product->id) }}"
                               class="price-btn">PRICE</a>

                            <form
                                action="{{ route('admin.products.destroy', $product->id) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this product?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-btn">
                                    DELETE
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="9" style="text-align:center;">
                        No products found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $products->links() }}
    </div>

</div>
</body>
</html>
