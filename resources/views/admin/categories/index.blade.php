
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vetri Enterprises - Categories</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            margin: 0;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            overflow-x: auto;
        }

        h2 { color: #1e293b; }

        .dashboard-btn, .add-btn, .edit-btn,
        .delete-btn, .transfer-btn {
            display: inline-block;
            padding: 10px 14px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .dashboard-btn { background: #f07818; }
        .dashboard-btn:hover { background: #d65f08; }

        .add-btn { background: #2563eb; }
        .add-btn:hover { background: #1d4ed8; }

        .edit-btn { background: #16a34a; }
        .edit-btn:hover { background: #15803d; }

        .delete-btn { background: #dc2626; }
        .delete-btn:hover { background: #b91c1c; }

        .transfer-btn { background: #7c3aed; }
        .transfer-btn:hover { background: #6d28d9; }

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

        th { background: #1e293b; color: white; }

        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .action-buttons form { margin: 0; }

        .transfer-form {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            max-width: 180px;
        }

        .success-message { color: green; }
        .error-message { color: red; }

        @media(max-width: 600px) {
            body { padding: 10px; }
            .container { padding: 12px; }
        }
    </style>
</head>

<body>
<div class="container">

    <h2>VETRI ENTERPRISES - CATEGORY MANAGEMENT</h2>

    <a href="{{ route('admin.dashboard') }}" class="dashboard-btn">
        ← Back to Dashboard
    </a>

    <br><br>

    <a href="{{ route('admin.categories.create') }}" class="add-btn">
        + Add New Category
    </a>

    @if(session('success'))
        <p class="success-message">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="error-message">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        <p class="error-message">{{ $errors->first() }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Tamil Name</th>
                <th>Slug</th>
                <th>Products</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->name_ta }}</td>
                    <td>{{ $category->slug }}</td>
                    <td>{{ $category->products_count ?? $category->products()->count() }}</td>

                    <td>
                        <div class="action-buttons">

                            <a class="edit-btn"
                               href="{{ route('admin.categories.edit', $category->id) }}">
                                EDIT
                            </a>

                            @if($category->products()->exists())
                                <form class="transfer-form"
                                      method="POST"
                                      action="{{ route('admin.categories.transfer-products', $category->id) }}"
                                      onsubmit="return confirm('Transfer all products from this category?')">
                                    @csrf

                                    <select name="target_category_id" required>
                                        <option value="">Select destination</option>

                                        @foreach($categories as $target)
                                            @if($target->id != $category->id)
                                                <option value="{{ $target->id }}">
                                                    {{ $target->name }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>

                                    <button class="transfer-btn" type="submit">
                                        TRANSFER
                                    </button>
                                </form>
                            @endif

                            <form method="POST"
                                  action="{{ route('admin.categories.destroy', $category->id) }}"
                                  onsubmit="return confirm('Delete this category?')">
                                @csrf
                                @method('DELETE')

                                <button class="delete-btn" type="submit">
                                    DELETE
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No categories found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $categories->links() }}

</div>
</body>
</html>
