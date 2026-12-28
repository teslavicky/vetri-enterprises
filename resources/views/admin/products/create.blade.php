
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Vetri Enterprises</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }

        h2 { color: #222; }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            margin-top: 25px;
            padding: 13px 25px;
            background: #1769aa;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .back {
            color: #1769aa;
            text-decoration: none;
        }

        .error {
            color: #d00;
            margin-top: 10px;
        }

        small {
            color: #666;
        }
    </style>
</head>

<body>

<div class="container">

    <a class="back" href="{{ route('admin.products.index') }}">
        ← Back to Products
    </a>

    <h2>Add New Product</h2>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Product Category *</label>
        <select name="category_id" required>
            <option value="">Select Category</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Product Name *</label>
        <input type="text"
               name="name"
               value="{{ old('name') }}"
               placeholder="Enter product name"
               required>

        <label>Product SKU *</label>
        <input type="text"
               name="sku"
               value="{{ old('sku') }}"
               placeholder="Example: VE-LED-002"
               required>

        <label>Product Slug</label>
        <input type="text"
               name="slug"
               value="{{ old('slug') }}"
               placeholder="Optional">

        <label>HSN Code</label>
        <input type="text"
               name="hsn_code"
               value="{{ old('hsn_code') }}"
               placeholder="Example: 940510"
               inputmode="numeric"
               pattern="[0-9]{4}|[0-9]{6}|[0-9]{8}"
               maxlength="8">

        <small>Enter 4, 6 or 8 digit HSN Code.</small>

        <label>GST Rate (%) *</label>
        <input type="number"
               name="gst_rate"
               value="{{ old('gst_rate', 18) }}"
               min="0"
               max="100"
               step="0.01"
               required>

        <label>Product Unit *</label>
        <select name="unit" required>
            <option value="piece" {{ old('unit', 'piece') == 'piece' ? 'selected' : '' }}>Piece</option>
            <option value="box" {{ old('unit') == 'box' ? 'selected' : '' }}>Box</option>
            <option value="meter" {{ old('unit') == 'meter' ? 'selected' : '' }}>Meter</option>
            <option value="set" {{ old('unit') == 'set' ? 'selected' : '' }}>Set</option>
            <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kg</option>
        </select>

        <label>Product Image</label>
        <input type="file"
               name="product_image"
               accept=".jpg,.jpeg,.png,.webp">

        <small>Allowed: JPG, JPEG, PNG, WEBP. Maximum size: 2 MB.</small>

        <br>

        <button type="submit">Save Product</button>

    </form>

</div>

</body>
</html>
