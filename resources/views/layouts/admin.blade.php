<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vetri Enterprises - Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family:Arial,sans-serif;background:#f3f4f6;margin:0;">

    @include('layouts.navigation')

    <main style="padding:25px;">
        @yield('content')
    </main>

</body>
</html>