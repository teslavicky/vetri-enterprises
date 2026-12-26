
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Vetri Enterprises</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fa; color: #222; }
        header { background: #172554; color: white; padding: 18px 6%; }
        header a { color: white; text-decoration: none; }
        .container { max-width: 1000px; margin: 30px auto; padding: 20px; }
        .layout { display: grid; grid-template-columns: 1.3fr 0.7fr; gap: 25px; }
        .card { background: white; padding: 25px; border-radius: 10px; }
        label { display: block; margin: 14px 0 6px; font-weight: bold; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; }
        textarea { min-height: 90px; resize: vertical; }
        button { margin-top: 20px; background: #e65c00; color: white; border: 0; padding: 14px 25px; border-radius: 5px; cursor: pointer; width: 100%; }
        .total { font-size: 24px; font-weight: bold; color: #e65c00; }
        .item { border-bottom: 1px solid #eee; padding: 12px 0; }
        @media(max-width:700px) { .layout { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<header>
    <h2>VETRI ENTERPRISES</h2>
    <a href="{{ route('cart.index') }}">← Back to Cart</a>
</header>

<div class="container">
    <h1>Checkout</h1>

    @if($errors->any())
        <div style="color:red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="layout">

        <div class="card">
            <h2>Customer Details</h2>

            <form action="{{ route('checkout.place') }}" method="POST">
                @csrf

                <label>Full Name *</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required>

                <label>Mobile Number *</label>
                <input type="tel" name="mobile" value="{{ old('mobile') }}" pattern="[0-9]{10}" maxlength="10" required>

                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}">

                <label>GSTIN (Optional)</label>
                <input type="text" name="gstin" value="{{ old('gstin') }}" maxlength="15" style="text-transform:uppercase;">

                <label>Delivery Address *</label>
                <textarea name="address" required>{{ old('address') }}</textarea>

                <label>City *</label>
                <input type="text" name="city" value="{{ old('city') }}" required>

                <label>District *</label>
                <input type="text" name="district" value="{{ old('district') }}" required>

                <label>State *</label>
                <input type="text" name="state" value="{{ old('state', 'Tamil Nadu') }}" required>

                <label>PIN Code *</label>
                <input type="text" name="pincode" value="{{ old('pincode') }}" pattern="[0-9]{6}" maxlength="6" required>

                <button type="submit">PLACE ORDER</button>
            </form>
        </div>

        <div class="card">
            <h2>Order Summary</h2>

            @foreach($cart as $item)
                <div class="item">
                    <strong>{{ $item['name'] }}</strong>
                    <p>Quantity: {{ $item['quantity'] }}</p>
                    <p>₹{{ number_format($item['price'], 2) }}</p>
                    <strong>₹{{ number_format($item['price'] * $item['quantity'], 2) }}</strong>
                </div>
            @endforeach

            <p>Total Amount</p>
            <div class="total">₹{{ number_format($total, 2) }}</div>
        </div>

    </div>
</div>

</body>
</html>
