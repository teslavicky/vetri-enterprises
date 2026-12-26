
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category - Vetri Enterprises</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }
        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            margin-top: 22px;
            padding: 12px 22px;
            background: #1769aa;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        a {
            color: #1769aa;
            text-decoration: none;
        }
        .error { color: red; }
    </style>
</head>
<body>

<div class="container">

    <a href="{{ route('admin.categories.index') }}">← Back to Categories</a>

    <h2>Edit Category</h2>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Category Name *</label>
        <input type="text" name="name"
            value="{{ old('name', $category->name) }}" required>

        <label>Category Name (Tamil)</label>
        <input type="text" name="name_ta"
            value="{{ old('name_ta', $category->name_ta) }}">

        <label>Category Slug *</label>
        <input type="text" name="slug"
            value="{{ old('slug', $category->slug) }}" required>

        <button type="submit">Update Category</button>
    </form>

</div>

</body>
</html>
