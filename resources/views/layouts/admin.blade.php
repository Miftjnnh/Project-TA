<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>

        @yield('title')

    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f5f7fb;
            overflow-x: hidden;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ======================
   SIDEBAR
====================== */

        .sidebar {

            width: 220px;
            min-height: 100vh;

            background: #0d6efd;
            /* BLUE */

            position: fixed;

            left: 0;
            top: 0;

            transition: .3s;

            box-shadow:
                0 0 20px rgba(0, 0, 0, .08);

            z-index: 1000;
        }

        .sidebar.collapsed {

            width: 75px;

        }

        .sidebar.collapsed .menu-text,
        .sidebar.collapsed .sidebar-title,
        .sidebar.collapsed .sidebar-subtitle {

            display: none;

        }

        .sidebar-header {

            padding: 18px 15px;

            border-bottom:
                1px solid rgba(255, 255, 255, .15);

            margin-bottom: 15px;
        }

        .sidebar-title {

            font-size: 20px;

            letter-spacing: .5px;
        }

        .sidebar-subtitle {

            font-size: 12px;
        }

        .sidebar .nav-link {

            color: white;

            padding: 10px 12px;

            border-radius: 12px;

            margin-bottom: 4px;

            transition: .2s;
        }

        .sidebar .nav-link:hover {

            background:
                rgba(255, 255, 255, .15);
        }

        .sidebar .nav-link.active {

            background: white;

            color: #0d6efd;
            /* BLUE */

            font-weight: 600;
        }

        .sidebar .nav-link i {

            font-size: 18px;
        }

        .sidebar.collapsed .nav-link {

            display: flex;

            justify-content: center;

            align-items: center;
        }

        .sidebar.collapsed .nav-link i {

            margin-right: 0 !important;
        }

        /* ======================
   MAIN CONTENT
====================== */

        .main-content {

            margin-left: 220px;

            width: 100%;

            transition: .3s;
        }

        .sidebar.collapsed+.main-content {

            margin-left: 75px;
        }

        /* ======================
   TOPBAR
====================== */

        .topbar {

            background: white;

            padding: 18px 30px;

            border-bottom:
                1px solid #e9ecef;
        }

        .content {

            padding: 30px;
        }

        /* ======================
   CARD
====================== */

        .stat-card {

            border: none;

            border-radius: 18px;

            transition: .3s;
        }

        .stat-card:hover {

            transform:
                translateY(-4px);
        }
    </style>

</head>

<body>

    <div class="wrapper">

        <!-- SIDEBAR -->

        <div class="sidebar p-3">

            <div
                class="sidebar-header d-flex justify-content-between align-items-center">

                <div>

                    <h5
                        class="sidebar-title text-white fw-bold mb-0">

                        Okey Pet Clinik

                    </h5>

                    <small
                        class="sidebar-subtitle text-white-50">

                        Admin Panel

                    </small>

                </div>

                <button
                    id="toggleSidebar"
                    class="btn btn-sm btn-outline-light">

                    <i class="bi bi-list"></i>

                </button>

            </div>

            <ul class="nav flex-column">

                <li class="nav-item">

                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                        <i class="bi bi-speedometer2 me-2"></i>

                        <span class="menu-text">

                            Dashboard

                        </span>

                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link"
                        data-bs-toggle="collapse"
                        href="#masterMenu">

                        <i class="bi bi-folder2-open me-2"></i>

                        <span class="menu-text">

                            Master Data

                        </span>

                    </a>

                    <div
                        class="collapse"
                        id="masterMenu">

                        <ul class="nav flex-column ms-3 mt-2">

                            <li>

                                <a
                                    href="{{ route('layanan.index') }}"
                                    class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}">

                                    <i class="bi bi-heart-pulse me-2"></i>

                                    Layanan

                                </a>

                            </li>

                            <li>

                                <a
                                    href="{{ route('produk.index') }}"
                                    class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}">

                                    <i class="bi bi-capsule-pill me-2"></i>

                                    <span class="menu-text">

                                        Produk & Obat

                                    </span>

                                </a>

                            </li>

                        </ul>

                    </div>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link"
                        data-bs-toggle="collapse"
                        href="#transaksiMenu">

                        <i class="bi bi-receipt-cutoff me-2"></i>

                        <span class="menu-text">
                            Transaksi
                        </span>

                    </a>

                    <div class="collapse" id="transaksiMenu">

                        <ul class="nav flex-column ms-3 mt-2">

                            <li>

                                <a
                                    href="{{ route('admin.reservasi.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}">

                                    <i class="bi bi-calendar-check me-2"></i>

                                    Reservasi

                                </a>

                            </li>

                            <li>

                                <a
                                    href="{{ route('admin.pesanan.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">

                                    <i class="bi bi-cart-check me-2"></i>

                                    Pesanan

                                </a>

                            </li>

                            <li>

                                <a
                                    href="{{ route('admin.pembayaran.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">

                                    <i class="bi bi-credit-card me-2"></i>

                                    Pembayaran

                                </a>

                            </li>

                        </ul>

                    </div>

                </li>

                <li class="nav-item">

                    <a
                        href="{{ route('admin.pelanggan.index') }}"
                        class="nav-link {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">

                        <i class="bi bi-people me-2"></i>

                        <span class="menu-text">
                            Pelanggan
                        </span>

                    </a>

                </li>
                <li class="nav-item">

                    <a
                        href="{{ route('user.index') }}"
                        class="nav-link">

                        <i class="bi bi-people me-2"></i>

                        <span class="menu-text">

                            Manajemen User

                        </span>

                    </a>

                </li>

                <li class="nav-item mt-4">

                    <form
                        action="/logout"
                        method="POST">

                        @csrf

                        <button
                            type="submit"
                            class="btn btn-outline-light w-100">

                            Logout

                        </button>

                    </form>

                </li>

            </ul>

        </div>

        <!-- MAIN CONTENT -->

        <div class="main-content">

            <div class="topbar">

                <h5 class="fw-semibold mb-0">

                    @yield('title')

                </h5>

            </div>

            <div class="content">

                @yield('content')

            </div>

        </div>

    </div>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <script>
        const sidebar =
            document.querySelector('.sidebar');

        const toggleBtn =
            document.getElementById('toggleSidebar');

        toggleBtn.addEventListener(
            'click',
            function() {

                sidebar.classList.toggle('collapsed');

            }
        );
    </script>

</body>

</html>