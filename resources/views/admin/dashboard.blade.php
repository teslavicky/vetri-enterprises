
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vetri Enterprises | Admin Dashboard</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #243247;
        }

        .sidebar {
            position: fixed;
            width: 240px;
            height: 100vh;
            background: #123b70;
            color: white;
            padding: 25px 15px;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin: 5px 0;
            border-radius: 7px;
        }

        .sidebar a:hover { background: #24568f; }

        .main {
            margin-left: 240px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #0000000a;
        }

        .card h3 {
            font-size: 15px;
            color: #718096;
        }

        .card p {
            font-size: 26px;
            font-weight: bold;
            margin: 12px 0 0;
            color: #123b70;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 25px;
        }

        button {
            background: #123b70;
            color: white;
            border: 0;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
        }

        @media(max-width: 850px) {
            .sidebar { width: 190px; }
            .main { margin-left: 190px; padding: 18px; }
            .cards { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 550px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }
            .main { margin-left: 0; }
            .cards { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">VETRI ENTERPRISES</div>

    <a href="/admin/dashboard">Dashboard</a>
    <a href="<a href="{{ route('admin.products.index') }}">Products</a>
    <a href="#">Categories</a>
    <a href="#">Stock Management</a>
    <a href="#">Customers</a>
    <a href="#">GST Verification</a>
    <a href="#">Orders</a>
    <a href="#">Payments</a>
    <a href="#">Reports</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Admin Dashboard</h1>
            <p>Welcome to Vetri Enterprises Management</p>
        </div>
        <strong>{{ auth()->user()->name }}</strong>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Total Products</h3>
            <p>0</p>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <p>0</p>
        </div>

        <div class="card">
            <h3>Total Customers</h3>
            <p>1</p>
        </div>

        <div class="card">
            <h3>Pending GST Verification</h3>
            <p>0</p>
        </div>
    </div>

    <div class="section">
        <h2>Business Overview</h2>
        <p>Your Vetri Enterprises admin panel is ready.</p>
        <p>Product, stock, customer and order management modules will be connected next.</p>
    </div>

</main>

</body>
</html>
