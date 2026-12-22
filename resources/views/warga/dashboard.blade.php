<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Warga | SIPAS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sipas-design-system.css') }}">
    <script src="{{ asset('js/sipas-icons.js') }}" defer></script>
</head>

<body class="bg-[#f2fcf5] font-[Plus_Jakarta_Sans] text-[#151d1a]">
    <div class="min-h-screen">
        <header class="bg-white border-b border-[#e1ebe4]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#3a6753]">SIPAS</p>
                    <h1 class="text-xl font-extrabold text-[#003629]">Dashboard Warga</h1>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="flex gap-2">
                    <a href="{{ route('warga.profil.index') }}" class="rounded-xl border border-[#bceed4] px-4 py-2 text-sm font-bold text-[#003629]">Profil</a>
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-[#ba1a1a] px-4 py-2 text-sm font-bold text-white transition hover:bg-[#93000a]">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 pb-28 flex flex-col gap-6">
            <section class="rounded-2xl bg-[#003629] text-white p-6">
                <p class="text-sm text-[#baeed9]">Selamat datang</p>
                <h2 class="mt-1 text-2xl font-extrabold">{{ $warga->nama }}</h2>
                <p class="mt-2 text-sm text-[#d7eee3]">Kode Warga: {{ $warga->kode_warga }} · Status:
                    {{ ucfirst($warga->status) }}
                </p>
            </section>

            <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#404945]">Tagihan Aktif</p>
                    <p class="mt-2 text-3xl font-extrabold text-[#003629]">{{ $tagihanAktif }}</p>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#404945]">Total Kewajiban</p>
                    <p class="mt-2 text-2xl font-extrabold text-[#ba1a1a]">Rp{{ number_format($totalKewajiban, 0, ',',
                        '.') }}</p>
                </div>
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#404945]">Jatuh Tempo Terdekat</p>
                    @if($jatuhTempoTerdekat)
                    <p class="mt-2 text-xl font-extrabold text-[#003629]">
                        {{ $jatuhTempoTerdekat->tanggal_jatuh_tempo->translatedFormat('d F Y') }}
                    </p>
                    <p class="mt-1 text-xs text-[#404945]">{{ $jatuhTempoTerdekat->iuran?->nama_iuran }}</p>
                    @else
                    <p class="mt-2 text-xl font-extrabold text-[#3a6753]">Tidak ada</p>
                    @endif
                </div>
            </section>

            <section class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="rounded-xl bg-white p-4 text-center">
                    <p class="text-xs text-[#404945]">Lunas</p>
                    <p class="mt-1 text-xl font-bold text-[#3a6753]">{{ $ringkasanStatus['lunas'] }}</p>
                </div>
                <div class="rounded-xl bg-white p-4 text-center">
                    <p class="text-xs text-[#404945]">Belum Bayar</p>
                    <p class="mt-1 text-xl font-bold">{{ $ringkasanStatus['belum_bayar'] }}</p>
                </div>
                <div class="rounded-xl bg-white p-4 text-center">
                    <p class="text-xs text-[#404945]">Menunggu</p>
                    <p class="mt-1 text-xl font-bold">{{ $ringkasanStatus['menunggu_verifikasi'] }}</p>
                </div>
                <div class="rounded-xl bg-white p-4 text-center">
                    <p class="text-xs text-[#404945]">Ditolak</p>
                    <p class="mt-1 text-xl font-bold text-[#ba1a1a]">{{ $ringkasanStatus['ditolak'] }}</p>
                </div>
            </section>

            <section class="rounded-2xl bg-white p-5 shadow-sm overflow-x-auto">
                <h3 class="text-lg font-bold text-[#003629]">Daftar Tagihan</h3>
                <table class="mt-4 w-full text-left border-collapse">
                    <thead class="bg-[#ecf6ef] text-xs uppercase text-[#404945]">
                        <tr>
                            <th class="p-3 rounded-l-lg">Iuran</th>
                            <th class="p-3">Periode</th>
                            <th class="p-3">Nominal</th>
                            <th class="p-3">Jatuh Tempo</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 rounded-r-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e6f0ea]">
                        @forelse($tagihans as $tagihan)
                        <tr class="text-sm">
                            <td class="p-3 font-semibold">{{ $tagihan->iuran?->nama_iuran ?? '-' }}</td>
                            <td class="p-3">{{ $tagihan->periode?->translatedFormat('F Y') }}</td>
                            <td class="p-3 font-bold">Rp{{ number_format($tagihan->nominal, 0, ',', '.') }}</td>
                            <td class="p-3">{{ $tagihan->tanggal_jatuh_tempo?->translatedFormat('d F Y') ?? '-' }}</td>
                            <td class="p-3">{{ ucfirst(str_replace('_', ' ', $tagihan->status)) }}</td>
                            <td class="p-3">
                                @php
                                    $pendingMidtrans = $tagihan->status === 'menunggu_verifikasi'
                                        ? $tagihan->pembayarans->first(fn($p) => $p->status === 'menunggu_verifikasi' && $p->isMidtrans())
                                        : null;
                                @endphp
                                @if($tagihan->status !== 'lunas' && $tagihan->status !== 'menunggu_verifikasi')
                                <a href="{{ route('warga.pembayaran.create', $tagihan) }}" class="inline-block rounded-lg bg-[#003629] px-3 py-2 text-xs font-bold text-white">Bayar</a>
                                @elseif($pendingMidtrans)
                                <a href="{{ route('warga.pembayaran.show', $pendingMidtrans) }}" class="inline-block rounded-lg border border-[#3a6753] px-3 py-2 text-xs font-bold text-[#003629] hover:bg-[#ecf6ef]">Lanjutkan / Cek</a>
                                @else
                                <span class="text-xs text-[#404945]">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-[#404945]">Belum ada tagihan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <h3 class="text-lg font-bold text-[#003629]">Riwayat Pembayaran</h3>
                    <div class="mt-4 flex flex-col divide-y divide-[#e6f0ea]">
                        @forelse($riwayatPembayaran as $pembayaran)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold">{{ $pembayaran->tagihan?->iuran?->nama_iuran ?? '-' }}</p>
                                <p class="text-xs text-[#404945]">
                                    {{ $pembayaran->tanggal_bayar?->translatedFormat('d F Y') ?? '-' }} ·
                                    {{ ucfirst($pembayaran->metode) }}{{ $pembayaran->isMidtrans() ? ' (Midtrans)' : '' }} ·
                                    {{ ucfirst(str_replace('_', ' ', $pembayaran->status)) }}
                                </p>
                            </div>
                            <p class="font-bold">Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                        </div>
                        @empty
                        <p class="py-6 text-center text-sm text-[#404945]">Belum ada riwayat pembayaran.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <h3 class="text-lg font-bold text-[#003629]">Informasi Profil</h3>
                    <dl class="mt-4 grid grid-cols-1 gap-3 text-sm">
                        <div>
                            <dt class="text-[#404945]">Nama</dt>
                            <dd class="font-bold">{{ $warga->nama }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#404945]">Alamat</dt>
                            <dd class="font-bold">{{ $warga->alamat }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#404945]">RT / RW</dt>
                            <dd class="font-bold">{{ $warga->rt ?: '-' }} / {{ $warga->rw ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#404945]">Email Akun</dt>
                            <dd class="font-bold">{{ auth()->user()->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#404945]">Nomor Telepon</dt>
                            <dd class="font-bold">{{ $warga->no_telepon ?: '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </section>
        </main>

        @include('components.toast')
        @include('components.sahabat-sampah')
    </div>
</body>

</html>