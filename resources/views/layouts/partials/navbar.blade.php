<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">

    <div class="container">

        <a class="navbar-brand fw-bold">

            🐾 Okey Pet Clinic

        </a>

        <button
            class="navbar-toggler"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div
            class="collapse navbar-collapse"
            id="navbarNav">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">

                    <a class="nav-link"
                        href="/dashboard">

                        Beranda

                    </a>

                </li>
                <li class="nav-item">

                    <a class="nav-link"
                        href="{{ route('hewan.index') }}">

                        Hewan Saya

                    </a>

                </li>
                <li class="nav-item">

                    <a
                        href="{{ route('pelanggan.produk.index') }}"
                        class="nav-link">

                        Produk

                    </a>

                <li class="nav-item dropdown">

                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown">

                        Aktivitas Saya

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">

                        <li>

                            <a
                                href="{{ route('reservasi.index') }}"
                                class="dropdown-item">

                                <i class="bi bi-calendar-check me-2"></i>

                                Reservasi

                            </a>

                        </li>

                        <li>

                            <a
                                href="{{ route('reservasi.riwayat') }}"
                                class="dropdown-item">

                                <i class="bi bi-clock-history me-2"></i>

                                Riwayat Reservasi

                            </a>

                        </li>

                        <li>

                            <a
                                href="{{ route('pembayaran.riwayat') }}"
                                class="dropdown-item">

                                <i class="bi bi-credit-card me-2"></i>

                                Riwayat Pembayaran

                            </a>

                        </li>

                        <li>

                            <a
                                href="{{ route('pesanan.riwayat') }}"
                                class="dropdown-item">

                                <i class="bi bi-bag-check me-2"></i>

                                Pesanan Saya

                            </a>

                        </li>

                    </ul>
            </ul>
            <a href="{{ route('cart.index') }}" class="btn btn-outline-dark position-relative">
                <i class="bi bi-cart3"></i>

                @if(count(session('cart', [])) > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    {{ count(session('cart', [])) }}
                </span>
                @endif
            </a>

            <div class="dropdown">

                <button
                    class="btn btn-success dropdown-toggle"
                    data-bs-toggle="dropdown">

                    <i class="bi bi-three-dots-vertical"></i>

                </button>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>

                        <a
                            class="dropdown-item"
                            href="{{ route('profil.index') }}">

                            Profil Saya

                        </a>

                    </li>

                    <li>

                        <hr class="dropdown-divider">

                    </li>

                    <li>

                        <form
                            action="/logout"
                            method="POST">

                            @csrf

                            <button
                                class="dropdown-item text-danger">

                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        </div>

    </div>

</nav>