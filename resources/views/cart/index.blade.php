
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | Vetri Enterprises</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f7fa; color: #222; }
        header { background: #102b50; color: white; padding: 20px 7%; font-size: 23px; font-weight: bold; }
        header span { color: #ffb52e; }
        .container { max-width: 1100px; margin: 40px auto; padding: 20px; }
        h1 { color: #102b50; margin-bottom: 25px; }
        .message, .error { padding: 14px; border-radius: 6px; margin-bottom: 20px; }
        .message { background: #e1f5e9; color: #16834a; }
        .error { background: #ffe5e5; color: #b42318; }
        .cart-layout { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
        .cart-item, .summary { background: white; padding: 22px; border-radius: 10px; margin-bottom: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .cart-item { display: flex; align-items: center; gap: 20px; }
        .cart-item img { width: 100px; height: 100px; object-fit: contain; background: #f5f7fa; border-radius: 6px; }
        .product-info { flex: 1; }
        .product-info h3, .summary h2 { color: #102b50; margin-bottom: 10px; }
        .price { color: #16834a; font-weight: bold; margin-bottom: 10px; }
        input[type="number"] { width: 75px; padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
        button { border: none; padding: 9px 13px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .update { background: #102b50; color: white; }
        .remove { background: #dc3545; color: white; margin-top: 8px; }
        .total { font-size: 23px; color: #16834a; font-weight: bold; margin: 20px 0; }
        .continue, .checkout { display: block; text-align: center; padding: 13px 16px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 12px; }
        .continue { background: #ffb52e; color: #102b50; }
        .checkout { background: #16834a; color: white; }
        .empty { background: white; padding: 40px; text-align: center; border-radius: 10px; }
        @media(max-width: 750px) {
            .cart-layout { grid-template-columns: 1fr; }
            .cart-item { flex-wrap: wrap; }
        }
    </style>
</head>
<body>

<header>VETRI <span>ENTERPRISES</span></header>

<div class="container">
    <h1>🛒 Shopping Cart</h1>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if(count($cart) > 0)
        <div class="cart-layout">
            <div>
                @foreach($cart as $id => $item)
                    <div class="cart-item">
                        @if(!empty($item['image']))
                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}">
                        @else
                            <img src="https://placehold.co/100x100?text=Product" alt="Product">
                        @endif

                        <div class="product-info">
                            <h3>{{ $item['name'] }}</h3>
                            <div class="price">₹{{ number_format($item['price'], 2) }}</div>

                            <form action="{{ route('cart.update', $id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" required>
                                <button type="submit" class="update">Update</button>
                            </form>

                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="remove">Remove</button>
                            </form>

                            <p style="margin-top:10px;">
                                Subtotal:
                                <strong>₹{{ number_format($item['price'] * $item['quantity'], 2) }}</strong>
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="summary">
                <h2>Order Summary</h2>
                <p>Total Products: {{ count($cart) }}</p>

                <div class="total">
                    Total: ₹{{ number_format($total, 2) }}
                </div>

                <a href="{{ route('checkout.index') }}" class="checkout">
                    PROCEED TO CHECKOUT →
                </a>

                <a href="/" class="continue">Continue Shopping</a>
            </div>
        </div>
    @else
        <div class="empty">
            <h2>Your cart is empty!</h2>
            <p style="margin:15px 0; color:#777;">Add products to your shopping cart.</p>
            <a href="/" class="continue">Start Shopping</a>
        </div>
    @endif
</div>

</body>
</html>
