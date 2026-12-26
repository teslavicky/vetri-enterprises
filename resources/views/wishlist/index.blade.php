
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - Vetri Enterprises</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #222;
        }

        header {
            background: #102542;
            color: white;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 { font-size: 24px; }

        header a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 18px;
        }

        .page-title {
            font-size: 28px;
            margin-bottom: 25px;
        }

        .message {
            background: #e4f7e9;
            color: #176b32;
            padding: 13px;
            margin-bottom: 18px;
            border-radius: 6px;
        }

        .error {
            background: #ffe8e8;
            color: #a32121;
            padding: 13px;
            margin-bottom: 18px;
            border-radius: 6px;
        }

        .wishlist-card {
            background: white;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .product-image {
            width: 120px;
            height: 120px;
            object-fit: contain;
            background: #f5f5f5;
            border-radius: 8px;
            padding: 8px;
        }

        .details { flex: 1; }

        .details h3 {
            font-size: 19px;
            margin-bottom: 10px;
        }

        .sku {
            color: #777;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .price {
            color: #087443;
            font-size: 20px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        button, .shop-btn {
            border: none;
            padding: 11px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            font-size: 13px;
        }

        .add-btn {
            background: #102542;
            color: white;
        }

        .remove-btn {
            background: #ffe5e5;
            color: #c62828;
        }

        .empty {
            background: white;
            text-align: center;
            padding: 55px 20px;
            border-radius: 10px;
        }

        .empty h2 { margin-bottom: 12px; }

        .shop-btn {
            display: inline-block;
            background: #102542;
            color: white;
            margin-top: 20px;
        }

        @media(max-width: 600px) {
            header { padding: 18px; }
            .wishlist-card {
                align-items: flex-start;
                flex-wrap: wrap;
            }
            .product-image {
                width: 90px;
                height: 90px;
            }
            .actions {
                width: 100%;
                flex-direction: row;
            }
            .actions form { flex: 1; }
            .actions button { width: 100%; }
        }
    </style>
</head>

<body>

<header>
    <h2>VETRI ENTERPRISES</h2>

    <nav>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('cart.index') }}">Cart</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </nav>
</header>

<div class="container">

    <h1 class="page-title">❤️ My Wishlist</h1>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @forelse($wishlists as $wishlist)

        @php
            $product = $wishlist->product;

            $retailPrice = $product->prices
                ->where('price_type', 'retail')
                ->where('is_active', true)
                ->where('min_quantity', '<=', 1)
                ->filter(function ($price) {
                    return $price->max_quantity === null || $price->max_quantity >= 1;
                })
                ->sortBy('min_quantity')
                ->first();

            $image = $product->images->first();
        @endphp

        @if($product)

        <div class="wishlist-card">

            @if($image)
                <img
                    src="{{ asset('storage/' . $image->image_path) }}"
                    alt="{{ $product->name }}"
                    class="product-image">
            @else
                <div class="product-image"></div>
            @endif

            <div class="details">

                <h3>{{ $product->name }}</h3>

                <div class="sku">
                    SKU: {{ $product->sku }}
                </div>

                <div class="price">
                    @if($retailPrice)
                        ₹{{ number_format((float) $retailPrice->unit_price, 2) }}
                    @else
                        Price not available
                    @endif
                </div>

            </div>

            <div class="actions">

                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="quantity" value="1">

                    <button type="submit" class="add-btn">
                        ADD TO CART
                    </button>
                </form>

                <form action="{{ route('wishlist.destroy', $wishlist->id) }}" method="POST"
                      onsubmit="return confirm('Remove this product from wishlist?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="remove-btn">
                        REMOVE
                    </button>
                </form>

            </div>

        </div>

        @endif

    @empty

        <div class="empty">
            <h2>Your Wishlist is Empty</h2>
            <p>You have not added any products to your wishlist yet.</p>

            <a href="{{ url('/') }}" class="shop-btn">
                CONTINUE SHOPPING
            </a>
        </div>

    @endforelse

</div>

</body>
</html>
