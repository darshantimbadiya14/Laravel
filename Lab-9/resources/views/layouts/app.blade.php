<!DOCTYPE html>
<html>
<head>
    <title>@yield('title') - My Laravel Website</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        nav {
            background: #222;
            padding: 18px;
            text-align: center;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 15px;
        }
        nav a:hover {
            color: orange;
        }
        .container {
            padding: 40px;
            min-height: 300px;
            text-align: center;
        }
        footer {
            background: #222;
            color: white;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>
<body>

    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/services">Services</a>
        <a href="/contact">Contact</a>
        <a href="/help">Help</a>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer>
        <p>Copyright © 2026 My Laravel Website</p>
    </footer>

</body>
</html>
