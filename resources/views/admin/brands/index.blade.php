
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vetri Enterprises - Brands</title>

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

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .dashboard-btn { background: #f07818; }
        .dashboard-btn:hover { background: #d65f08; }

        .add-btn { background: #2563eb; }
        .add-btn:hover { background: #1d4ed8; }

        .edit-btn { background: #16a34a; }
        .edit-btn:hover { background: #15803d; }

        .delete-btn { background: #dc2626; }
        .delete-btn:hover { background: #b91c1c; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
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

        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .action-buttons form { margin: 0; }

        .status-active { color: green; font-weight: bold; }
        .status-inactive { color: red; font-weight: bold; }

        @media(max-width: 600px) {
            body { padding: 10px; }
            .container { padding: 12px; }
        }
    </style>
</head>

<body>
<div class="container">

    <h2>VETRI ENTERPRISES - BRAND MANAGEMENT</h2>

    <a href="{{ route('admin.dashboard') }}" class="btn dashboard-btn">
        ← Back to Dashboard
    </a>

    <br><br>

    <a href="{{ route('admin.brands.create') }}" class="btn add-btn">
        + Add New Brand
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
                <th>Brand Name</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($brands as $brand)
                <tr>
                    <td>{{ $brand->id }}</td>
                    <td>{{ $brand->name }}</td>
                    <td>{{ $brand->slug }}</td>

                    <td>
                        @if($brand->is_active)
                            <span class="status-active">Active</span>
                        @else
                            <span class="status-inactive">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <div class="action-buttons">

                            <a href="{{ route('admin.brands.edit', $brand->id) }}"
                               class="btn edit-btn">
                                EDIT
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.brands.destroy', $brand->id) }}"
                                  onsubmit="return confirm('Delete this brand?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn delete-btn">
                                    DELETE
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No brands found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $brands->links() }}

</div>
</body>
</html>
