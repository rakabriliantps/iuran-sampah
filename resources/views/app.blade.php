<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | SIPAS</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    <div class="app-shell">

        <aside class="sidebar">

            <a href="{{ route('dashboard') }}" class="brand">
                <div class="brand-logo">♻</div>
                <div>
                    <strong>SIPAS</strong>
                    <small>Pengelolaan Iuran Sampah</small>
                </div>
            </a>

            <div class="nav-heading">MENU UTAMA</div>

            <nav class="navigation">

                <a href="{{ route('dashboard') }}" class="nav-link active">
                    <span class="nav-icon">▦</span>
                    Dashboard
                </a>

                <a href="{{ route('admin.warga.index') }}" class="nav-link">
                    <span class="nav-icon">♙</span>
                    Data Warga
                </a>

                <a href="#" class="nav-link disabled">
                    <span class="nav-icon">Rp</span>
                    Data Iuran
                    <small>Segera</small>
                </a>

                <a href="#" class="nav-link disabled">
                    <span class="nav-icon">▤</span>
                    Tagihan
                    <small>Segera</small>
                </a>

                <a href="#" class="nav-link disabled">
                    <span class="nav-icon">⇄</span>
                    Pembayaran
                    <small>Segera</small>
                </a>

                <a href="#" class="nav-link disabled">
                    <span class="nav-icon">▥</span>
                    Laporan
                    <small>Segera</small>
                </a>

                <div class="nav-heading second-heading">LAYANAN</div>

                <a href="#" class="nav-link disabled">
                    <span class="nav-icon">✧</span>
                    Sahabat Sampah
                    <small>Segera</small>
                </a>

            </nav>

            <div class="sidebar-bottom">
                <div class="help-card">
                    <div class="help-icon">♻</div>
                    <strong>Lingkungan Bersih</strong>
                    <p>
                        Administrasi lebih mudah,
                        lingkungan lebih terjaga.
                    </p>
                </div>

                <div class="admin-profile">
                    <div class="admin-avatar">A</div>
                    <div>
                        <strong>Administrator</strong>
                        <small>Pengelola Sistem</small>
                    </div>
                </div>
            </div>

        </aside>

        <main class="main-area">

            <header class="topbar">
                <div>
                    <span class="breadcrumb">SIPAS</span>
                    <span class="breadcrumb-divider">/</span>
                    <strong>@yield('page', 'Dashboard')</strong>
                </div>

                <div class="topbar-right">
                    <span class="online-status">
                        <span></span>
                        Sistem Aktif
                    </span>
                    <div class="top-avatar">A</div>
                </div>
            </header>

            <section class="page-content">
                @yield('content')
            </section>

            <footer class="footer">
                © {{ date('Y') }} SIPAS -
                Sistem Informasi Pengelolaan Iuran Sampah
            </footer>

        </main>

    </div>

</body>

</html>