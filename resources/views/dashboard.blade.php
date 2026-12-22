@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page', 'Dashboard Admin')

@section('content')
<div class="p-space-lg lg:p-space-xl flex flex-col gap-space-xl max-w-7xl mx-auto w-full">
    <!-- Header Section with Tactical Badges & Quick Meta -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
        <div class="flex flex-col gap-space-xs">
            <div class="flex items-center gap-space-xs text-primary font-label-md text-label-md tracking-wider uppercase font-bold">
                <span class="w-2 h-2 rounded-full bg-primary animate-pulse">
                </span>
                <span>
                    {{ config('sipas.wilayah', 'Pengelolaan Retribusi Lingkungan') }}
                </span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight font-extrabold">
                Dashboard Admin
            </h1>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
                Ringkasan operasional dan administrasi iuran sampah. Pantau kelancaran kas kebersihan lingkungan secara berkala.
            </p>
        </div>
        <!-- Live Sync / Period Info -->
        <div class="flex items-center gap-space-sm bg-surface-container-low px-space-md py-space-sm rounded-xl shadow-sm self-start md:self-auto">
            <span class="material-symbols-outlined text-secondary text-[20px]">
                calendar_today
            </span>
            <div class="flex flex-col">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase font-semibold">
                    Buku Kas Periode
                </span>
                <span class="font-label-md text-label-md text-on-surface font-bold">
                    {{ $periodeLabel }}
                </span>
            </div>
        </div>
    </div>
    <!-- 4 Clean Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
        <!-- Card 1: Total Warga -->
        <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between gap-space-md">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[24px]">
                        group
                    </span>
                </div>
                <span class="px-space-sm py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm font-bold text-on-surface-variant uppercase">
                    Terdaftar
                </span>
            </div>
            <div>
                <span class="font-label-sm text-label-sm text-on-surface-variant font-medium block">
                    Total Kepala Keluarga
                </span>
                <div class="flex items-baseline gap-space-xs mt-0.5">
                    <span class="font-headline-lg text-headline-lg font-extrabold text-on-surface">
                        {{ $totalWargaAktif }}
                    </span>
                    <span class="font-label-md text-label-md text-on-surface-variant">
                        KK Aktif
                    </span>
                </div>
            </div>
            <div class="pt-space-xs flex items-center gap-1 text-on-surface-variant font-label-sm text-label-sm">
                <span class="material-symbols-outlined text-[16px] text-secondary">
                    home_pin
                </span>
                <span>
                    Warga dengan status aktif
                </span>
            </div>
        </div>
        <!-- Card 2: Sudah Bayar -->
        <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between gap-space-md">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 rounded-xl bg-secondary-container flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">
                        check_circle
                    </span>
                </div>
                <span class="px-space-sm py-0.5 rounded-full bg-secondary-container font-label-sm text-label-sm font-bold text-on-secondary-container">
                    {{ number_format($persentaseLunas, 1, ',', '.') }}% Lunas
                </span>
            </div>
            <div>
                <span class="font-label-sm text-label-sm text-on-surface-variant font-medium block">
                    Warga Sudah Bayar
                </span>
                <div class="flex items-baseline gap-space-xs mt-0.5">
                    <span class="font-headline-lg text-headline-lg font-extrabold text-primary">
                        {{ $wargaSudahBayar }}
                    </span>
                    <span class="font-label-md text-label-md text-on-surface-variant">
                        / {{ $totalWargaAktif }} KK
                    </span>
                </div>
            </div>
            <div class="w-full bg-surface-container rounded-full h-1.5 overflow-hidden">
                <div class="bg-primary h-1.5 rounded-full" style="width: {{ $persentaseLunas }}%"></div>
            </div>
        </div>
        <!-- Card 3: Belum Bayar -->
        <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between gap-space-md">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 rounded-xl bg-error-container flex items-center justify-center text-error">
                    <span class="material-symbols-outlined text-[24px]">
                        pending_actions
                    </span>
                </div>
                <span class="px-space-sm py-0.5 rounded-full bg-error-container font-label-sm text-label-sm font-bold text-on-error-container">
                    Menunggu
                </span>
            </div>
            <div>
                <span class="font-label-sm text-label-sm text-on-surface-variant font-medium block">
                    Warga Belum Bayar
                </span>
                <div class="flex items-baseline gap-space-xs mt-0.5">
                    <span class="font-headline-lg text-headline-lg font-extrabold text-error">
                        {{ $wargaBelumBayar }}
                    </span>
                    <span class="font-label-md text-label-md text-on-surface-variant">
                        KK Tertunggak
                    </span>
                </div>
            </div>
            <div class="pt-space-xs flex items-center gap-1 text-error font-label-sm text-label-sm">
                <span class="material-symbols-outlined text-[16px]">
                    priority_high
                </span>
                <span>
                    Memiliki tagihan belum lunas
                </span>
            </div>
        </div>
        <!-- Card 4: Total Pendapatan Iuran -->
        <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between gap-space-md">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[24px]">
                        payments
                    </span>
                </div>
                <span class="px-space-sm py-0.5 rounded-full bg-surface-container-high font-label-sm text-label-sm font-bold text-primary">
                    {{ $periodeLabel }}
                </span>
            </div>
            <div>
                <span class="font-label-sm text-label-sm text-on-surface-variant font-medium block">
                    Total Pendapatan Terkumpul
                </span>
                <div class="flex items-baseline gap-space-xs mt-0.5">
                    <span class="font-headline-lg text-headline-lg font-extrabold text-on-surface">
                        Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                    </span>
                </div>
            </div>
            <div class="pt-space-xs flex items-center gap-1 text-on-surface-variant font-label-sm text-label-sm">
                <span class="material-symbols-outlined text-[16px] text-primary">
                    trending_up
                </span>
                <span>
                    Target tagihan: Rp{{ number_format($targetTagihan, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>
    <!-- Main Grid: Tables & Quick Admin Panel -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
        <!-- Table Section (8 Cols) -->
        <div class="lg:col-span-8 flex flex-col gap-space-md bg-surface-container-lowest p-space-lg rounded-xl shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
                <div>
                    <h2 class="font-headline-sm text-headline-sm text-primary font-bold">
                        Pembayaran Terbaru
                    </h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Catatan penerimaan retribusi sampah warga terkini
                    </p>
                </div>
                <div class="flex items-center gap-space-xs">
                    <a href="{{ route('admin.pembayaran.index') }}" class="px-space-md py-space-xs bg-surface-container hover:bg-surface-container-high text-on-surface font-label-sm text-label-sm rounded-lg transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">payments</span>
                        <span>Kelola Pembayaran</span>
                    </a>
                </div>
            </div>
            <!-- Table Responsive Container -->
            <div class="w-full max-w-full overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                            <th class="py-3 px-space-md rounded-l-lg">
                                Nama Warga
                            </th>
                            <th class="py-3 px-space-md">
                                Nomor Rumah
                            </th>
                            <th class="py-3 px-space-md">
                                Periode
                            </th>
                            <th class="py-3 px-space-md">
                                Nominal
                            </th>
                            <th class="py-3 px-space-md">
                                Status
                            </th>
                            <th class="py-3 px-space-md">
                                Tanggal Bayar
                            </th>
                            <th class="py-3 px-space-md">
                                RT / RW
                            </th>
                            <th class="py-3 px-space-md text-right rounded-r-lg">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container font-body-md text-body-md">
                        @forelse ($pembayaranTerbaru as $pembayaran)
                        @php
                        $namaWarga = $pembayaran->tagihan?->warga?->nama ?? '-';
                        $kataNama = preg_split('/\s+/', trim($namaWarga));
                        $inisial = strtoupper(substr($kataNama[0] ?? '-', 0, 1).substr($kataNama[1] ?? '', 0, 1));
                        $warga = $pembayaran->tagihan?->warga;
                        $lokasi = collect([$warga?->rt ? 'RT '.$warga->rt : null, $warga?->rw ? 'RW '.$warga->rw : null])->filter()->implode(' / ');
                        @endphp
                        <tr class="hover:bg-surface-container-low/50 transition-colors">
                            <td class="py-3.5 px-space-md font-label-md text-label-md font-bold text-on-surface">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-full bg-primary-fixed text-primary font-bold flex items-center justify-center text-xs">
                                        {{ $inisial ?: '-' }}
                                    </span>
                                    <span>{{ $namaWarga }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-space-md text-on-surface-variant font-medium">
                                {{ $lokasi ?: '-' }}
                            </td>
                            <td class="py-3.5 px-space-md text-on-surface-variant text-sm">
                                {{ optional($pembayaran->tagihan?->periode)->translatedFormat('F Y') ?? '-' }}
                            </td>
                            <td class="py-3.5 px-space-md font-bold text-on-surface">
                                Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-space-md">
                                @if ($pembayaran->status === 'terverifikasi')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold">
                                    <span class="material-symbols-outlined text-[14px]">check</span>
                                    <span>Terverifikasi</span>
                                </span>
                                @elseif ($pembayaran->status === 'ditolak')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-bold">
                                    <span class="material-symbols-outlined text-[14px]">close</span>
                                    <span>Ditolak</span>
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed-variant font-label-sm text-label-sm font-bold">
                                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                                    <span>Menunggu Verifikasi</span>
                                </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-space-md text-on-surface-variant text-sm">
                                {{ $pembayaran->tanggal_bayar ? $pembayaran->tanggal_bayar->translatedFormat('d F Y') : '-' }}
                            </td>
                            <td class="py-3.5 px-space-md text-on-surface-variant text-sm">
                                {{ $lokasi }}
                            </td>
                            <td class="py-3.5 px-space-md text-right">
                                <a href="{{ route('admin.pembayaran.index') }}" class="px-space-sm py-1 bg-surface-container hover:bg-surface-container-high text-primary font-label-sm text-label-sm rounded-lg transition-colors">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="py-8 px-space-md text-center text-on-surface-variant">
                                Belum ada data pembayaran.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between pt-space-xs text-on-surface-variant font-label-sm text-label-sm">
                <span>Menampilkan {{ $pembayaranTerbaru->count() }} pembayaran terbaru</span>
            </div>
        </div>
        <!-- Right Column: Quick Actions & Due Date Reminder (4 Cols) -->
        <div class="lg:col-span-4 flex flex-col gap-space-md">
            <!-- Due Date Notification Card -->
            <div class="bg-surface-container-low p-space-md rounded-xl shadow-sm flex flex-col gap-space-sm relative overflow-hidden">
                <div class="flex items-start gap-space-sm">
                    <div class="w-10 h-10 rounded-xl bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">alarm</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-label-sm text-label-sm uppercase tracking-wider text-tertiary-container font-extrabold">
                            Batas Akhir Iuran
                        </span>
                        @if ($iuranTerdekat)
                        <span class="font-headline-sm text-headline-sm font-bold text-on-surface mt-0.5">
                            {{ $iuranTerdekat->tanggal_jatuh_tempo->translatedFormat('d F Y') }}
                        </span>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                            {{ $iuranTerdekat->nama_iuran }}{{ $iuranTerdekat->cakupan ? ' — '.$iuranTerdekat->cakupan : '' }}
                        </p>
                        @else
                        <span class="font-headline-sm text-headline-sm font-bold text-on-surface mt-0.5">
                            Belum diatur
                        </span>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                            Belum ada tanggal jatuh tempo pada iuran aktif.
                        </p>
                        @endif
                    </div>
                </div>
                <div class="mt-space-xs pt-space-xs flex items-center justify-between">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">
                        @if ($iuranTerdekat)
                        @if ($sisaHariJatuhTempo > 0)
                        Sisa Waktu: {{ $sisaHariJatuhTempo }} Hari
                        @elseif ($sisaHariJatuhTempo === 0)
                        Jatuh tempo hari ini
                        @else
                        Sudah melewati jatuh tempo {{ abs($sisaHariJatuhTempo) }} hari
                        @endif
                        @else
                        Belum ada jadwal
                        @endif
                    </span>
                    <a href="{{ route('admin.iuran.index') }}" class="text-primary hover:text-primary-container font-label-sm text-label-sm font-bold flex items-center gap-1">
                        <span>Kelola Iuran</span>
                        <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                    </a>
                </div>
            </div>
            <!-- Quick Actions Panel -->
            <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
                <div class="flex items-center justify-between">
                    <h3 class="font-headline-sm text-headline-sm text-primary font-bold">
                        Aksi Cepat Admin
                    </h3>
                    <span class="material-symbols-outlined text-on-surface-variant text-[20px]">
                        bolt
                    </span>
                </div>
                <div class="flex flex-col gap-space-sm">
                    <!-- Modal Shortcut: Catat Pembayaran -->
                    <a href="{{ route('admin.pembayaran.index') }}" class="w-full h-12 bg-primary text-on-primary hover:bg-primary-container font-label-lg text-label-lg rounded-xl shadow-sm flex items-center justify-center gap-space-sm transition-all transform active:scale-98">
                        <span class="material-symbols-outlined text-[20px]">
                            fact_check
                        </span>
                        <span>
                            Kelola & Verifikasi Pembayaran
                        </span>
                    </a>
                    <!-- Tambah Data Warga -->
                    <a href="{{ route('admin.warga.create') }}" class="w-full h-12 bg-surface-container hover:bg-surface-container-high text-primary font-label-lg text-label-lg rounded-xl flex items-center justify-center gap-space-sm transition-colors">
                        <span class="material-symbols-outlined text-[20px]">person_add</span>
                        <span>Tambah Data Warga</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection