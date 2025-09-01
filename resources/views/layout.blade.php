<!DOCTYPE html>
<html>
<head>
    <title>CatatUang</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            margin: 0;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #343a40;
            padding: 20px;
        }
        .content {
            flex: 1;
            padding: 30px;
        }
        .sidebar a {
            color: #fff;
            padding: 10px 15px;
            display: block;
            text-decoration: none;
            border-left: 4px solid transparent;
            margin-bottom: 10px;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .sidebar a.active {
            background-color: #495057;
            border-left: 4px solid #0d6efd;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark px-3">
        <span class="navbar-brand mb-0 h1">CatatUang</span>
    </nav>

    <!-- Layout: Sidebar + Content -->
    <div class="d-flex">

        <!-- Sidebar -->
        <div class="sidebar">
            <h5 class="text-white mb-4">Menu</h5>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.index') ? 'active' : '' }}">
                <i class="bi bi-table me-2"></i> Pencatatan
            </a>
            <a href="{{ route('history') }}" class="{{ request()->routeIs('history') ? 'active' : '' }}">
                <i class="bi bi-calendar3 me-2"></i> History
            </a>
        </div>

        <!-- Konten Utama -->
        <div class="content">
            @yield('content')
        </div>

    </div>

</body>
</html>
