<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Ordering App</title>

    <!-- ✅ REQUIRED: Bootstrap CSS (fixes modal issue) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Reset and body style */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #fff8f0;
            color: #333;
        }

        /* Navigation bar */
        header {
            background: #e00000;
            color: white;
            padding: 12px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .logo { font-weight: bold; font-size: 22px; }
        nav a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
            transition: 0.3s;
        }
        nav a:hover { text-decoration: underline; color: #ffe0e0; }

        main { padding: 30px; min-height: 70vh; }

        footer {
            background: #e00000;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <header>
        <div class="logo">🍔 Food Ordering</div>
        <nav>
            <a href="/">Home</a>
            @auth
                @if(auth()->user()->role == 'admin')
                    <a href="/admin/dashboard">Dashboard</a>
                @endif

                <a href="{{ route('cart.index') }}">
                    🛒 Cart 
                    @php
                        $cart = session()->get('cart', []);
                        $cartCount = array_sum(array_column($cart, 'quantity'));
                    @endphp
                    @if($cartCount > 0)
                        ({{ $cartCount }})
                    @endif
                </a>

                <span>Hello, {{ auth()->user()->name }}!</span>
                <a href="/logout">Logout</a>
            @else
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            @endauth
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')

    <footer>
        © 2025 Food Ordering App | Designed by Joel | Created by Dereck and Francis Jay
    </footer>
</body>
</html>
