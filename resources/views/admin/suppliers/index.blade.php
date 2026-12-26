
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Management - Vetri Enterprises</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
        }

        .header {
            background: #172554;
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .header h2 { margin: 0; }

        .container {
            padding: 25px;
            max-width: 1200px;
            margin: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            color: white;
            text-decoration: none;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
        }

        .btn-add { background: #2563eb; }
        .btn-add:hover { background: #1d4ed8; }

        .btn-edit { background: #16a34a; }
        .btn-edit:hover { background: #15803d; }

        .btn-delete { background: #dc2626; }
        .btn-delete:hover { background: #b91c1c; }

        .btn-back { background: #f07818; }
        .btn-back:hover { background: #d65f08; }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #0000000d;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 13px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #f8fafc;
            color: #172554;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            background: #dcfce7;
            color: #166534;
            font-weight: bold;
        }

        .inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .message {
            padding: 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .actions form { margin: 0; }

        .pagination { margin-top: 20px; }

        @media(max-width: 600px) {
            .container { padding: 12px; }
            .header { padding: 16px; }
        }
    </style>
</head>

<body>

<div class="header">
    <h2>VETRI ENTERPRISES</h2>
    <span>Supplier Management</span>
</div>

<div class="container">

    <div class="topbar">
        <div>
            <h2>Suppliers</h2>
            <p>Manage your business suppliers</p>
        </div>

        <a href="{{ route('admin.suppliers.create') }}" class="btn btn-add">
            + Add Supplier
        </a>
    </div>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="message" style="background:#fee2e2;color:#991b1b;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Supplier Name</th>
                    <th>Mobile</th>
                    <th>GSTIN</th>
                    <th>City</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($suppliers as $supplier)
                    <tr>
                        <td>{{ $supplier->supplier_code }}</td>
                        <td>{{ $supplier->name }}</td>
                        <td>{{ $supplier->mobile ?? '-' }}</td>
                        <td>{{ $supplier->gstin ?? '-' }}</td>
                        <td>{{ $supplier->city ?? '-' }}</td>

                        <td>
                            @if($supplier->is_active)
                                <span class="status">Active</span>
                            @else
                                <span class="status inactive">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">

                                <a class="btn btn-edit"
                                   href="{{ route('admin.suppliers.edit', $supplier) }}">
                                    EDIT
                                </a>

                                @if($supplier->is_active)
                                    <form method="POST"
                                          action="{{ route('admin.suppliers.destroy', $supplier) }}"
                                          onsubmit="return confirm('Deactivate this supplier?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            DEACTIVATE
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:30px;">
                            No suppliers found. Click Add Supplier to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $suppliers->links() }}
        </div>
    </div>

    <p style="margin-top:20px;">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-back">
            ← Back to Admin Dashboard
        </a>
    </p>

</div>
</body>
</html>
