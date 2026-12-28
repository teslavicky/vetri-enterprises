
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Vetri Enterprises</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h2 { color: #1e293b; }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .save-btn {
            margin-top: 25px;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .back-link {
            color: #2563eb;
            text-decoration: none;
        }

        .product-image {
            width: 130px;
            height: 130px;
            object-fit: contain;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px;
            display: block;
            margin-top: 10px;
        }

        .error {
            color: red;
            font-size: 13px;
        }

        small {
            color: #666;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>EDIT PRODUCT</h2>

    <a href="{{ route('admin.products.index') }}" class="back-link">
        ← Back to Products
    </a>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Product Category</label>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Product Name</label>
        <input type="text" name="name"
               value="{{ old('name', $product->name) }}" required>

        <label>SKU</label>
        <input type="text" name="sku"
               value="{{ old('sku', $product->sku) }}" required>

        <label>Product Slug</label>
        <input type="text" name="slug"
               value="{{ old('slug', $product->slug) }}">

        <label>HSN Code</label>
        <input type="text"
               name="hsn_code"
               value="{{ old('hsn_code', $product->hsn_code) }}"
               placeholder="Example: 940510"
               inputmode="numeric"
               pattern="[0-9]{4}|[0-9]{6}|[0-9]{8}"
               maxlength="8">

        <small>Enter 4, 6 or 8 digit HSN Code.</small>

        <label>GST Rate (%)</label>
        <input type="number" name="gst_rate"
               value="{{ old('gst_rate', $product->gst_rate) }}"
               min="0" max="100" step="0.01" required>

        <label>Unit</label>
        <select name="unit" required>
            @foreach(['piece', 'box', 'set', 'kg', 'meter', 'packet'] as $unit)
                <option value="{{ $unit }}"
                    {{ old('unit', $product->unit) == $unit ? 'selected' : '' }}>
                    {{ ucfirst($unit) }}
                </option>
            @endforeach
        </select>

        <label>Current Product Image</label>

        @if($product->images->isNotEmpty())
            <img
                src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                class="product-image"
                alt="{{ $product->name }}"
            >
        @else
            <p>No image uploaded.</p>
        @endif

        <label>Upload New Image (Optional)</label>
        <input type="file" name="product_image"
               accept=".jpg,.jpeg,.png,.webp">

        <small>Allowed: JPG, JPEG, PNG, WEBP. Maximum size: 2 MB.</small>

        <button type="submit" class="save-btn">
            UPDATE PRODUCT
        </button>

    </form>

</div>

</body>
</html>
