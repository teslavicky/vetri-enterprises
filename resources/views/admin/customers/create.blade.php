
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Customer - Vetri Enterprises</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 25px;
        }
        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.08);
        }
        h2 { color: #222; margin-top: 0; }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }
        .field { margin-bottom: 16px; }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }
        textarea { resize: vertical; }
        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn {
            padding: 12px 20px;
            border: 0;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
        }
        .save { background: #16a34a; }
        .back { background: #f07818; }
        .error { color: #dc2626; font-size: 13px; margin-top: 5px; }
        @media(max-width: 600px) {
            body { padding: 12px; }
            .container { padding: 18px; }
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="container">

    <h2>Add New Customer</h2>
    <p>Vetri Enterprises – Customer Registration</p>

    @if ($errors->any())
        <div style="background:#fee2e2;padding:12px;border-radius:6px;margin-bottom:15px;">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.customers.store') }}">
        @csrf

        <div class="grid">
            <div class="field">
                <label>Customer Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="field">
                <label>Mobile Number *</label>
                <input type="tel" name="mobile" value="{{ old('mobile') }}" required>
            </div>

            <div class="field">
                <label>Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="field">
                <label>GSTIN Number</label>
                <input type="text" name="gstin" value="{{ old('gstin') }}" maxlength="20">
            </div>

            <div class="field">
                <label>Password *</label>
                <input type="password" name="password" required minlength="8">
            </div>

            <div class="field">
                <label>Confirm Password *</label>
                <input type="password" name="password_confirmation" required minlength="8">
            </div>

            <div class="field">
                <label>City</label>
                <input type="text" name="city" value="{{ old('city') }}">
            </div>

            <div class="field">
                <label>State</label>
                <input type="text" name="state" value="{{ old('state') }}">
            </div>

            <div class="field">
                <label>Pincode</label>
                <input type="text" name="pincode" value="{{ old('pincode') }}" maxlength="10">
            </div>
        </div>

        <div class="field">
            <label>Address</label>
            <textarea name="address" rows="3">{{ old('address') }}</textarea>
        </div>

        <div class="buttons">
            <button type="submit" class="btn save">Save Customer</button>
            <a href="{{ route('admin.customers.index') }}" class="btn back">Back</a>
        </div>
    </form>
</div>
</body>
</html>
