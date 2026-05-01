<!DOCTYPE html>
<html>
<head>
    <title>Rice System</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
        }

        .navbar {
            background: #2196F3;
            padding: 15px;
            display: flex;
            gap: 15px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="/dashboard">📊 Dashboard</a>
    <a href="/rices">🍚 Rice</a>
    <a href="/orders">🧾 Orders</a>
    <a href="/payments">💳 Payments</a>
</div>

<div class="container">
    @yield('content')
</div>

</body>
</html>