
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category - Vetri Enterprises</title>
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
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        h2 { color: #222; }
        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }
        input, textarea {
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
            border: 0;
            border-radius: 5px;
            cursor: pointer;
        }
        .back { color: #1769aa; text-decoration: none; }
        .error { color: #d00; margin-top: 5px; }
    </style>
</head>
<body>

<div class="container">

    <a class="back" href="{{ route('admin.categories.index') }}">← Back to Categories</a>

    <h2>Add New Category</h2>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf

        <label>Category Name *</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Example: LED Lights" required>

        <label>Category Name (Tamil)</label>
        <input type="text" name="name_ta" value="{{ old('name_ta') }}" placeholder="உதாரணம்: எல்.இ.டி விளக்குகள்">

        <label>Category Slug (Optional)</label>
        <input type="text" name="slug" value="{{ old('slug') }}" placeholder="Example: led-lights">

        <button type="submit">Save Category</button>
    </form>

</div>

</body>
</html>
