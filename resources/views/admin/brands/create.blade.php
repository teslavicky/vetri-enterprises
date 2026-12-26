
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Brand - Vetri Enterprises</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            margin: 0;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h2 { color: #1e293b; }

        label {
            display: block;
            margin: 18px 0 7px;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: 0;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
        }

        .dashboard-btn { background: #f07818; }
        .save-btn { background: #16a34a; }
        .dashboard-btn:hover { background: #d65f08; }
        .save-btn:hover { background: #15803d; }

        .error { color: red; font-size: 13px; }
        .back-link { margin-bottom: 20px; }
    </style>
</head>

<body>
<div class="container">

    <h2>ADD NEW BRAND</h2>

    <div class="back-link">
        <a href="{{ route('admin.brands.index') }}" class="btn dashboard-btn">
            ← Back to Brands
        </a>
    </div>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.brands.store') }}">
        @csrf

        <label>Brand Name *</label>
        <input type="text"
               name="name"
               value="{{ old('name') }}"
               placeholder="Enter brand name"
               required>

        <label>
            <input type="checkbox" name="is_active" value="1" checked>
            Active Brand
        </label>

        <br><br>

        <button type="submit" class="btn save-btn">
            SAVE BRAND
        </button>
    </form>

</div>
</body>
</html>
