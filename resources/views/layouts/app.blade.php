<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="web_dashboard" name="shell-type" />
    <title>@yield('title', 'Dashboard Admin') | SIPAS</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;display=swap"
        rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"
        rel="stylesheet" />

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('css/sipas-design-system.css') }}">
    <script src="{{ asset('js/sipas-icons.js') }}" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @layer base {

            html,
            body {
                margin: 0;
                padding: 0;
            }

            body {
                overscroll-behavior: none;
            }

            main>:first-child {
                margin-top: 0 !important;
            }

            main>:last-child {
                margin-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }
    </style>

    <style>
        @media (max-width: 900px) {
            aside.fixed.left-0 {
                width: 220px;
            }

            .pl-64 {
                padding-left: 220px;
            }

            header.fixed.left-64 {
                left: 220px;
            }
        }

        @media (max-width: 700px) {
            body {
                overflow-x: hidden;
            }

            aside.fixed.left-0 {
                position: static !important;
                width: 100% !important;
                height: auto;
                min-height: 0;
            }

            .pl-64 {
                padding-left: 0 !important;
                max-width: 100vw;
                overflow-x: hidden;
            }

            header.fixed.left-64 {
                position: static !important;
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
            }

            main.pt-16 {
                padding-top: 0;
            }

            .grid.lg\:grid-cols-12 {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
</head>

<body
    class="bg-surface font-body-md text-on-surface antialiased selection:bg-secondary-container selection:text-on-secondary-container">

    {{-- SIDEBAR --}}
    <aside
        class="fixed left-0 top-0 h-full w-64 bg-surface-container-low z-50 flex flex-col justify-between py-space-lg shadow-[0_1px_8px_rgba(27,77,62,0.04)]">

        <div class="flex flex-col">

            {{-- LOGO --}}
            <div class="px-space-lg mb-space-lg flex items-center gap-space-sm">
                <div
                    class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center shadow-[0_2px_8px_-2px_rgba(27,77,62,0.12)]">
                    <span class="material-symbols-outlined text-on-primary text-[22px]">
                        delete_sweep
                    </span>
                </div>

                <div class="flex flex-col">
                    <span class="font-headline-sm text-headline-sm text-primary leading-tight font-bold">
                        SIPAS
                    </span>

                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
                        Pengelolaan Iuran Sampah
                    </span>
                </div>
            </div>

            {{-- JUDUL MENU --}}
            <div class="px-space-md mb-space-sm">
                <span
                    class="px-space-sm font-label-sm text-label-sm text-on-surface-variant font-bold uppercase tracking-wider">
                    Menu Utama
                </span>
            </div>

            {{-- NAVIGASI --}}
            <nav class="flex flex-col gap-1.5 px-space-md">

                {{-- DASHBOARD --}}
                <a href="{{ route('dashboard') }}"
                    @class([ 'flex items-center gap-space-sm px-space-md py-space-sm transition-colors'
                    , 'bg-primary-container text-on-primary font-bold rounded-xl'=> request()->routeIs('dashboard'),
                    'text-on-surface-variant font-label-md text-label-md rounded-xl hover:bg-surface-container-high
                    hover:text-on-surface' => !request()->routeIs('dashboard'),
                    ])>
                    <span class="material-symbols-outlined text-[20px]">dashboard</span>
                    <span>Dashboard</span>
                </a>

                {{-- DATA WARGA --}}
                <a href="{{ route('admin.warga.index') }}"
                    @class([ 'flex items-center gap-space-sm px-space-md py-space-sm transition-colors'
                    , 'bg-primary-container text-on-primary font-bold rounded-xl'=> request()->routeIs('admin.warga.*'),
                    'text-on-surface-variant font-label-md text-label-md rounded-xl hover:bg-surface-container-high
                    hover:text-on-surface' => !request()->routeIs('admin.warga.*'),
                    ])>
                    <span class="material-symbols-outlined text-[20px]">group</span>
                    <span>Data Warga</span>
                </a>

                {{-- DATA IURAN --}}
                <a href="{{ route('admin.iuran.index') }}"
                    @class([ 'flex items-center gap-space-sm px-space-md py-space-sm transition-colors'
                    , 'bg-primary-container text-on-primary font-bold rounded-xl'=> request()->routeIs('admin.iuran.*'),
                    'text-on-surface-variant font-label-md text-label-md rounded-xl hover:bg-surface-container-high
                    hover:text-on-surface' => !request()->routeIs('admin.iuran.*'),
                    ])>
                    <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                    <span>Data Iuran</span>
                </a>

                {{-- DATA PEMBAYARAN --}}
                <a href="{{ route('admin.pembayaran.index') }}"
                    @class([ 'flex items-center gap-space-sm px-space-md py-space-sm transition-colors'
                    , 'bg-primary-container text-on-primary font-bold rounded-xl'=>
                    request()->routeIs('admin.pembayaran.*'),
                    'text-on-surface-variant font-label-md text-label-md rounded-xl hover:bg-surface-container-high
                    hover:text-on-surface' => !request()->routeIs('admin.pembayaran.*'),
                    ])>
                    <span class="material-symbols-outlined text-[20px]">payments</span>
                    <span>Data Pembayaran</span>
                </a>

                {{-- DATA TAGIHAN --}}
                <a href="{{ route('admin.tagihan.index') }}"
                    @class(['flex items-center gap-space-sm px-space-md py-space-sm transition-colors'
                    , 'bg-primary-container text-on-primary font-bold rounded-xl'=> request()->routeIs('admin.tagihan.*'),
                    'text-on-surface-variant font-label-md text-label-md rounded-xl hover:bg-surface-container-high
                    hover:text-on-surface' => !request()->routeIs('admin.tagihan.*'),
                    ])>
                    <span class="material-symbols-outlined text-[20px]">article</span>
                    <span>Data Tagihan</span>
                </a>

                {{-- LAPORAN --}}
                <a href="{{ route('admin.laporan.index') }}"
                    @class([ 'flex items-center gap-space-sm px-space-md py-space-sm transition-colors'
                    , 'bg-primary-container text-on-primary font-bold rounded-xl'=>
                    request()->routeIs('admin.laporan.*'),
                    'text-on-surface-variant font-label-md text-label-md rounded-xl hover:bg-surface-container-high
                    hover:text-on-surface' => !request()->routeIs('admin.laporan.*'),
                    ])>
                    <span class="material-symbols-outlined text-[20px]">assessment</span>
                    <span>Laporan</span>
                </a>

                {{-- PROFIL ADMIN --}}
                <a href="{{ route('admin.profil.index') }}"
                    @class([ 'flex items-center gap-space-sm px-space-md py-space-sm transition-colors'
                    , 'bg-primary-container text-on-primary font-bold rounded-xl'=>
                    request()->routeIs('admin.profil.*'),
                    'text-on-surface-variant font-label-md text-label-md rounded-xl hover:bg-surface-container-high
                    hover:text-on-surface' => !request()->routeIs('admin.profil.*'),
                    ])>
                    <span class="material-symbols-outlined text-[20px]">manage_accounts</span>
                    <span>Profil</span>
                </a>

            </nav>
        </div>

        {{-- INFORMASI ADMIN DAN LOGOUT --}}
        <div class="px-space-md flex flex-col gap-space-sm">

            <a href="{{ route('admin.profil.index') }}"
                title="Buka Profil Admin"
                class="mx-space-sm p-space-sm rounded-xl bg-surface-container-highest/60 hover:bg-surface-container-high transition-colors flex items-center gap-space-sm">

                <div
                    class="w-8 h-8 rounded-full bg-secondary flex items-center justify-center text-on-secondary font-label-sm text-label-sm font-bold shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                </div>

                <div class="flex flex-col truncate">
                    <span class="font-label-md text-label-md font-bold text-on-surface truncate">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </span>

                    <span class="font-label-sm text-label-sm text-on-surface-variant truncate">
                        Admin Lingkungan
                    </span>
                </div>
            </a>

            <form action="{{ route('logout') }}" class="px-space-sm" method="POST">
                @csrf

                <button
                    class="w-full flex items-center gap-space-sm px-space-md py-space-sm rounded-xl text-error font-label-md hover:bg-error-container hover:text-on-error-container transition-colors text-left"
                    type="submit">

                    <span class="material-symbols-outlined text-[20px]">
                        logout
                    </span>

                    <span>
                        Keluar (Logout)
                    </span>
                </button>
            </form>
        </div>
    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="pl-64">

        {{-- HEADER --}}
        <header
            class="fixed top-0 left-64 right-0 h-16 bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(27,77,62,0.04)] z-40 flex items-center justify-between px-space-lg">

            <div class="flex items-center gap-space-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-[20px]">
                    domain
                </span>

                <span class="font-label-md text-label-md font-medium">
                    Sistem Pengelolaan Retribusi Sampah Desa
                </span>
            </div>

            <div class="flex items-center gap-space-md">

                <div class="flex items-center gap-space-xs">

                    <a href="{{ route('admin.pembayaran.index', ['status' => 'menunggu_verifikasi']) }}"
                        title="Pembayaran Menunggu Verifikasi"
                        aria-label="Pembayaran Menunggu Verifikasi"
                        class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors">
                        <span class="material-symbols-outlined text-[20px]">
                            notifications
                        </span>
                    </a>

                    <button
                        type="button"
                        onclick="document.getElementById('ai-chat-toggle')?.click()"
                        title="Bantuan Sahabat Sampah"
                        aria-label="Bantuan Sahabat Sampah"
                        class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors">
                        <span class="material-symbols-outlined text-[20px]">
                            help_outline
                        </span>
                    </button>

                </div>

                <a href="{{ route('admin.profil.index') }}"
                    title="Profil Admin"
                    aria-label="Buka Profil Admin"
                    class="w-9 h-9 rounded-full bg-primary hover:bg-primary-container text-on-primary flex items-center justify-center transition-colors focus:outline-none focus:ring-2 focus:ring-primary/30">
                    <span class="material-symbols-outlined text-[18px]">
                        person
                    </span>
                </a>

            </div>
        </header>

        {{-- HALAMAN --}}
        <main class="relative pt-16 pb-24 sm:pb-28 bg-surface min-h-screen">
            <div class="flex flex-col w-full">
                @yield('content')
            </div>
        </main>

    </div>

    @include('components.toast')
    @include('components.sahabat-sampah')

</body>

</html>