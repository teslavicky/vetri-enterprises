
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Vetri Enterprises</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f5f6fa; color: #222; }

        header {
            background: #102542; color: white; padding: 20px 6%;
            display: flex; justify-content: space-between;
            align-items: center; flex-wrap: wrap; gap: 15px;
        }

        header h2 { font-size: 23px; }
        header a { color: white; text-decoration: none; margin-left: 15px; }

        .container { max-width: 1100px; margin: 40px auto; padding: 20px; }

        .product-box {
            background: white; padding: 30px; border-radius: 12px;
            display: grid; grid-template-columns: 1fr 1fr; gap: 35px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .image-box {
            background: #f7f7f7; border-radius: 10px; min-height: 350px;
            display: flex; align-items: center; justify-content: center;
        }

        .image-box img { width: 100%; max-height: 400px; object-fit: contain; }
        .product-info h1 { font-size: 28px; margin-bottom: 15px; }
        .meta { color: #777; margin: 10px 0; }
        .price { color: #087443; font-size: 30px; font-weight: bold; margin: 22px 0; }
        .stock { margin: 15px 0; color: #087443; font-weight: bold; }
        .quantity { width: 100px; padding: 12px; border: 1px solid #ccc; border-radius: 5px; margin: 15px 0; }

        .btn {
            border: none; padding: 13px 20px; border-radius: 5px;
            cursor: pointer; font-weight: bold; margin: 5px 5px 5px 0;
            text-decoration: none; display: inline-block;
        }

        .cart-btn { background: #102542; color: white; }
        .wishlist-btn { background: #ffe5e5; color: #c62828; }
        .back-btn { background: #eee; color: #333; }

        .account-box {
            background: #eff6ff; border: 1px solid #bfdbfe;
            padding: 14px; border-radius: 8px; margin-top: 15px;
        }

        .description { margin-top: 25px; line-height: 1.7; color: #555; }

        @media(max-width: 700px) {
            .product-box { grid-template-columns: 1fr; padding: 18px; }
            .image-box { min-height: 250px; }
            .product-info h1 { font-size: 23px; }
            header { padding: 18px; }
        }
    </style>
</head>

<body>

<header>
    <h2>VETRI ENTERPRISES</h2>
    <nav>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('cart.index') }}">Cart</a>
        <a href="{{ route('wishlist.index') }}">Wishlist ❤️</a>
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('profile.edit') }}">Profile</a>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </nav>
</header>

<div class="container">

    @php
        $isWholesaleApproved = auth()->check()
            && auth()->user()->wholesale_status === 'approved'
            && auth()->user()->gst_status === 'approved';

        $image = $product->images->first();

        $availableStock = $product->inventory
            ? $product->inventory->available_stock
            : 0;

        $retailPrice = $product->prices
            ->where('price_type', 'retail')
            ->where('is_active', true)
            ->filter(function ($price) {
                return $price->min_quantity <= 1
                    && ($price->max_quantity === null || $price->max_quantity >= 1);
            })
            ->sortBy('min_quantity')
            ->first();

        $wholesalePrices = $product->prices
            ->where('price_type', 'wholesale')
            ->where('is_active', true)
            ->sortBy('min_quantity')
            ->values();

        $wholesalePrice = $wholesalePrices->first(function ($price) {
            return $price->min_quantity <= 1
                && ($price->max_quantity === null || $price->max_quantity >= 1);
        });

        $displayPrice = $isWholesaleApproved
            ? $wholesalePrice
            : $retailPrice;
    @endphp

    <div class="product-box">

        <div class="image-box">
            @if($image)
                <img src="{{ asset('storage/' . $image->image_path) }}"
                     alt="{{ $product->name }}">
            @else
                <p>Product Image Not Available</p>
            @endif
        </div>

        <div class="product-info">

            <h1>{{ $product->name }}</h1>

            <p class="meta">SKU: {{ $product->sku }}</p>

            <p class="meta">
                Category: {{ $product->category->name ?? 'General' }}
            </p>

            <p class="meta">
                GST: {{ number_format((float) $product->gst_rate, 2) }}%
            </p>

            @if($isWholesaleApproved)
                <div class="account-box">
                    <strong style="color:#087443;">WHOLESALE ACCOUNT APPROVED</strong>
                    <p style="font-size:13px;margin-top:5px;">
                        Wholesale customer pricing is enabled.
                    </p>
                </div>
            @elseif(auth()->check())
                <div class="account-box">
                    <strong>RETAIL CUSTOMER</strong>
                    <p style="font-size:13px;margin-top:5px;">
                        Wholesale pricing will be available after Admin GST approval.
                    </p>
                </div>
            @endif

            <div class="price">
                @if($displayPrice)
                    ₹{{ number_format((float) $displayPrice->unit_price, 2) }}
                    <small style="font-size:13px;color:#777;">
                        / {{ $product->unit ?? 'piece' }}
                    </small>
                @else
                    Price not available
                @endif
            </div>

            @if($isWholesaleApproved && $wholesalePrices->isNotEmpty())
                <div style="background:#f0fdf4;padding:15px;border-radius:8px;margin:15px 0;">
                    <strong>Wholesale Quantity Pricing</strong>

                    @foreach($wholesalePrices as $price)
                        <p style="margin-top:8px;">
                            {{ $price->min_quantity }}+
                            @if($price->max_quantity)
                                (up to {{ $price->max_quantity }})
                            @endif
                            : ₹{{ number_format((float)$price->unit_price, 2) }}
                        </p>
                    @endforeach
                </div>
            @endif

            <p class="stock">
                @if($availableStock > 0)
                    In Stock: {{ $availableStock }}
                @else
                    Out of Stock
                @endif
            </p>

            @if(session('success'))
                <p style="color:green;margin:12px 0;">
                    {{ session('success') }}
                </p>
            @endif

            @if(session('error'))
                <p style="color:red;margin:12px 0;">
                    {{ session('error') }}
                </p>
            @endif

            @if($displayPrice && $availableStock > 0)

                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf

                    <label>Quantity:</label><br>

                    <input type="number" name="quantity" value="1"
                        min="1" max="{{ $availableStock }}"
                        class="quantity" required>

                    <br>

                    <button type="submit" class="btn cart-btn">
                        ADD TO CART
                    </button>
                </form>

            @else
                <p style="color:#c62828;margin:15px 0;">
                    Product currently unavailable for purchase.
                </p>
            @endif

            @auth
                <form action="{{ route('wishlist.store', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn wishlist-btn">
                        ❤️ ADD TO WISHLIST
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn wishlist-btn">
                    ❤️ LOGIN TO ADD WISHLIST
                </a>
            @endauth

            <a href="{{ route('cart.index') }}" class="btn back-btn">
                VIEW CART
            </a>

            <div class="description">
                <h3>Product Description</h3>
                <p>
                    {{ $product->description ?? $product->short_description ?? 'No description available.' }}
                </p>
            </div>

        </div>
    </div>
</div>

</body>
</html>
