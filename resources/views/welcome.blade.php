
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vetri Enterprises | Electricals & Accessories</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #222;
        }

        header {
            background: #102542;
            color: white;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 18px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: #ffb703;
        }

        .wishlist-count {
            color: #ffb703;
            font-weight: bold;
        }

        .hero {
            background: linear-gradient(120deg, #102542, #245b86);
            color: white;
            padding: 75px 7%;
            text-align: center;
        }

        .hero h1 {
            font-size: 38px;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .hero-btn {
            display: inline-block;
            background: #ffb703;
            color: #102542;
            padding: 14px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .section {
            max-width: 1200px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .section-title {
            font-size: 27px;
            margin-bottom: 25px;
            text-align: center;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .category-card {
            background: white;
            padding: 30px 15px;
            text-align: center;
            border-radius: 9px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
            font-weight: bold;
        }

        .category-icon {
            font-size: 35px;
            margin-bottom: 12px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .product-card {
            background: white;
            border-radius: 9px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            padding-bottom: 15px;
        }

        .product-image {
            width: 100%;
            height: 190px;
            object-fit: contain;
            padding: 12px;
            background: #fff;
        }

        .no-image {
            height: 190px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #eee;
            color: #777;
        }

        .product-info {
            padding: 12px 15px;
        }

        .product-info h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .sku {
            font-size: 12px;
            color: #777;
            margin-bottom: 8px;
        }

        .product-price {
            color: #087443;
            font-size: 19px;
            font-weight: bold;
            margin: 10px 0;
        }

        .product-btn {
            display: block;
            background: #102542;
            color: white;
            text-align: center;
            text-decoration: none;
            padding: 11px;
            margin-top: 12px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
        }

        .product-btn:hover {
            background: #245b86;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
        }

        .feature-card h3 {
            margin-bottom: 10px;
        }

        footer {
            background: #102542;
            color: white;
            text-align: center;
            padding: 30px 15px;
            margin-top: 50px;
            line-height: 1.8;
        }

        .empty-products {
            text-align: center;
            padding: 35px;
            background: white;
            border-radius: 8px;
        }

        @media(max-width: 850px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero h1 {
                font-size: 30px;
            }
        }

        @media(max-width: 550px) {
            header {
                padding: 18px;
            }

            nav {
                gap: 12px;
            }

            .product-grid,
            .category-grid,
            .features {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 50px 18px;
            }

            .hero h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<header>

    <div class="logo">
        VETRI ENTERPRISES
    </div>

    <nav>
        <a href="{{ url('/') }}">Home</a>
        <a href="#categories">Categories</a>
        <a href="#products">Products</a>

        <a href="{{ route('cart.index') }}">🛒 Cart</a>

        @auth
            <a href="{{ route('wishlist.index') }}">
                ❤️ Wishlist
                <span class="wishlist-count">
                    ({{ \App\Models\Wishlist::where('user_id', auth()->id())->count() }})
                </span>
            </a>

            <a href="{{ route('dashboard') }}">Dashboard</a>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Admin</a>
            @endif
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">❤️ Wishlist</a>
        @endauth
    </nav>

</header>


<!-- HERO SECTION -->

<section class="hero">

    <h1>Welcome to Vetri Enterprises</h1>

    <p>
        Your Trusted Partner for Electrical Products,
        LED Lights, CP Fittings and Accessories.
        <br>
        Wholesale & Retail Shopping Available.
    </p>

    <a href="#products" class="hero-btn">
        EXPLORE PRODUCTS
    </a>

</section>


<!-- CATEGORY SECTION -->

<section class="section" id="categories">

    <h2 class="section-title">Our Categories</h2>

    <div class="category-grid">

        <div class="category-card">
            <div class="category-icon">💡</div>
            LED Lights
        </div>

        <div class="category-card">
            <div class="category-icon">🔌</div>
            Electrical Wires
        </div>

        <div class="category-card">
            <div class="category-icon">🔘</div>
            Switches & Sockets
        </div>

        <div class="category-card">
            <div class="category-icon">🌀</div>
            Fans
        </div>

        <div class="category-card">
            <div class="category-icon">🚿</div>
            CP Fittings
        </div>

        <div class="category-card">
            <div class="category-icon">🛠️</div>
            Electrical Accessories
        </div>

    </div>

</section>


<!-- PRODUCT SECTION -->

<section class="section" id="products">

    <h2 class="section-title">Our Latest Products</h2>

    @if($products->count() > 0)

        <div class="product-grid">

            @foreach($products as $product)

                @php
                    $retailPrice = $product->prices
                        ->where('price_type', 'retail')
                        ->where('is_active', true)
                        ->where('min_quantity', '<=', 1)
                        ->filter(function ($price) {
                            return $price->max_quantity === null
                                || $price->max_quantity >= 1;
                        })
                        ->sortBy('min_quantity')
                        ->first();

                    $image = $product->images->first();
                @endphp

                <div class="product-card">

                    @if($image)
                        <img
                            src="{{ asset('storage/' . $image->image_path) }}"
                            alt="{{ $product->name }}"
                            class="product-image">
                    @else
                        <div class="no-image">
                            No Image Available
                        </div>
                    @endif

                    <div class="product-info">

                        <h3>{{ $product->name }}</h3>

                        <p class="sku">
                            SKU: {{ $product->sku }}
                        </p>

                        <div class="product-price">
                            @if($retailPrice)
                                ₹{{ number_format((float) $retailPrice->unit_price, 2) }}
                            @else
                                Price not available
                            @endif
                        </div>

                        <a
                            href="{{ route('product.details', $product->slug) }}"
                            class="product-btn">
                            VIEW PRODUCT
                        </a>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty-products">
            <h3>Products Coming Soon</h3>
            <p>Our products will be available shortly.</p>
        </div>

    @endif

</section>


<!-- FEATURES SECTION -->

<section class="section">

    <h2 class="section-title">Why Choose Us?</h2>

    <div class="features">

        <div class="feature-card">
            <h3>Quality Products</h3>
            <p>Reliable electrical products and accessories.</p>
        </div>

        <div class="feature-card">
            <h3>Wholesale & Retail</h3>
            <p>Shopping solutions for customers and businesses.</p>
        </div>

        <div class="feature-card">
            <h3>Customer Support</h3>
            <p>We are here to help with your product requirements.</p>
        </div>

    </div>

</section>


<!-- FOOTER -->

<footer>

    <h2>VETRI ENTERPRISES</h2>

    <p>Electricals | LED Lights | CP Fittings | Accessories</p>

    <p>Wholesale & Retail Business</p>

    <p>© {{ date('Y') }} Vetri Enterprises. All Rights Reserved.</p>

</footer>

</body>
</html>
