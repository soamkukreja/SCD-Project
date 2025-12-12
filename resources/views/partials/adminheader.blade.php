<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Admin Custom CSS -->
    <style>
        body {
            background-color: #f4f6f9;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            background: #ff69b4;
        }
        .sidebar h5 {
            color: #fff;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.5);
            padding-bottom: 10px;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .sidebar a:hover {
            background: #ff85c1;
        }

        /* Make sidebar sticky */
        .sticky-sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        /* Top Navbar */
        .topbar {
            background: #ff69b4;
            border-bottom: 1px solid #ff85c1;
        }
        .topbar .navbar-brand {
            color: #fff;
        }
        .topbar .btn-danger {
            background-color: #ff3d99;
            border-color: #ff3d99;
        }
        .topbar .btn-danger:hover {
            background-color: #ff1a75;
            border-color: #ff1a75;
        }
    </style>
</head>
<body>

<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg topbar shadow-sm px-4">
    <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">Admin Panel</a>
    <div class="ms-auto d-flex align-items-center">
        <span class="me-4 fw-bold text-white">ADMIN PANEL</span>
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="btn btn-danger btn-sm">
            Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>
</nav>

<!-- Layout -->
<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 p-0 sidebar sticky-sidebar">
            <div class="p-3">
                <h5 class="mb-3">Menu</h5>
                <ul class="nav flex-column gap-2">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"><i class="fas fa-home me-2"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.products.index') }}"><i class="fas fa-box me-2"></i> Products</a>
                    </li>
                    <li class="nav-item">
                <a href="{{ route('admin.categories.index') }}"><i class="fas fa-tags me-2"></i> Categories</a>
            </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.order.index') }}"><i class="fas fa-shopping-cart me-2"></i> Orders</a>
                    </li>
                   
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            @yield('content')
        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
