<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            height: 100vh;
            background: #2f3640;
            padding-top: 20px;
        }

        .sidebar .brand {
            color: white;
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #40739e;
        }

        /* CONTENT */
        .content {
            margin-left: 220px;
            padding: 20px;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand">Frozen Jaya Group</div>

    <a href="/dashboard">Home</a>
    <a href="/barang">Stock</a>
    <a href="/transaksi">Payment</a>
    <a href="/transaksi/riwayat">History</a>
    <a href="/scan">Scan QR</a>
</div>

<!-- CONTENT -->
<div class="content">
    @yield('content')
</div>

</body>
</html>