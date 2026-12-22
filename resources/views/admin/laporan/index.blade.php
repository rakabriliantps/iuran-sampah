@extends('layouts.app')

@section('title', 'Laporan Admin')
@section('page', 'Laporan')

@section('content')

<div class="min-h-screen bg-[#F5F8F5] px-5 py-7 lg:px-9">
    <div class="mx-auto max-w-[1500px] space-y-6">

        {{-- HEADER --}}
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs font-semibold tracking-wider text-[#638071]">
                <span class="h-2 w-2 rounded-full bg-[#355C4D]"></span>
                PENGELOLAAN ADMINISTRASI
            </div>

            <h1 class="text-2xl font-bold text-[#26352D] lg:text-3xl">
                Laporan Keuangan
            </h1>

            <p class="mt-2 text-sm text-[#77877C]">
                Ringkasan pemasukan dan tunggakan iuran warga.
            </p>
        </div>

        {{-- FILTER PERIODE --}}
        <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm">

            <div class="mb-4">
                <h3 class="font-bold text-[#26352D]">
                    Filter Periode Laporan
                </h3>

                <p class="mt-1 text-xs text-[#829087]">
                    Pilih rentang tanggal untuk melihat laporan.
                </p>
            </div>

            <form id="filterLaporan" action="{{ route('admin.laporan.index') }}" method="GET"
                class="flex flex-col items-end gap-3 sm:flex-row">

                <div class="w-full flex-1">
                    <label for="tanggal_mulai" class="mb-2 block text-xs font-semibold text-[#526258]">
                        Tanggal Mulai
                    </label>

                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                        class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none focus:border-[#6B9079] focus:ring-2 focus:ring-[#DDE8DE]">
                </div>

                <div class="w-full flex-1">
                    <label for="tanggal_selesai" class="mb-2 block text-xs font-semibold text-[#526258]">
                        Tanggal Selesai
                    </label>

                    <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                        value="{{ request('tanggal_selesai') }}"
                        class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none focus:border-[#6B9079] focus:ring-2 focus:ring-[#DDE8DE]">
                </div>

                <div class="w-full flex-1">
                    <label for="bulan" class="mb-2 block text-xs font-semibold text-[#526258]">Bulan</label>
                    <input type="month" id="bulan" name="bulan" value="{{ request('bulan') }}"
                        class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none">
                </div>

                <div class="w-full flex-1">
                    <label for="tahun" class="mb-2 block text-xs font-semibold text-[#526258]">Tahun</label>
                    <input type="number" id="tahun" name="tahun" min="2000" max="2100" value="{{ request('tahun') }}"
                        class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none">
                </div>

                <div class="flex w-full gap-2 sm:w-auto">

                    <button type="submit" form="filterLaporan"
                        class="flex-1 rounded-xl bg-[#355C4D] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#29483C] sm:flex-none">
                        Terapkan
                    </button>

                    <a href="{{ route('admin.laporan.index') }}"
                        class="flex-1 rounded-xl border border-[#E1E9E2] px-5 py-3 text-center text-sm font-semibold text-[#708076] transition hover:bg-gray-50 sm:flex-none">
                        Reset
                    </a>

                </div>
            </form>
        </div>

        {{-- KARTU RINGKASAN --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL PEMASUKAN --}}
            <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#829087]">
                            Total Pemasukan
                        </p>

                        <h2 class="mt-2 text-xl font-bold text-[#355C4D]">
                            Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                        </h2>

                        <p class="mt-2 text-xs text-[#829087]">
                            Pembayaran terverifikasi
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E5F0E7] text-[#355C4D]">
                        <span class="material-symbols-outlined text-2xl">
                            account_balance_wallet
                        </span>
                    </div>
                </div>
            </div>

            {{-- TRANSAKSI BERHASIL --}}
            <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#829087]">
                            Transaksi Berhasil
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-[#26352D]">
                            {{ $jumlahTransaksi }}
                        </h2>

                        <p class="mt-2 text-xs text-[#829087]">
                            Jumlah transaksi diterima
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E5F0E7] text-[#355C4D]">
                        <span class="material-symbols-outlined text-2xl">
                            check_circle
                        </span>
                    </div>
                </div>
            </div>

            {{-- TOTAL TUNGGAKAN --}}
            <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#829087]">
                            Total Tunggakan
                        </p>

                        <h2 class="mt-2 text-xl font-bold text-[#AF5550]">
                            Rp {{ number_format($totalTunggakan, 0, ',', '.') }}
                        </h2>

                        <p class="mt-2 text-xs text-[#829087]">
                            Nominal tagihan belum lunas
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#FBEDEC] text-[#AF5550]">
                        <span class="material-symbols-outlined text-2xl">
                            pending_actions
                        </span>
                    </div>
                </div>
            </div>

            {{-- JUMLAH TUNGGAKAN --}}
            <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#829087]">
                            Tagihan Menunggak
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-[#26352D]">
                            {{ $jumlahTunggakan }}
                        </h2>

                        <p class="mt-2 text-xs text-[#829087]">
                            Tagihan belum lunas
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#F2EFE5] text-[#8C7548]">
                        <span class="material-symbols-outlined text-2xl">
                            receipt_long
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- RINGKASAN METODE PEMBAYARAN --}}
        <div class="overflow-hidden rounded-2xl border border-[#E5EDE6] bg-white shadow-sm">

            <div class="border-b border-[#EDF1ED] p-5">
                <h3 class="font-bold text-[#26352D]">
                    Ringkasan Metode Pembayaran
                </h3>

                <p class="mt-1 text-xs text-[#829087]">
                    Pemasukan berdasarkan metode pembayaran yang digunakan.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-[#F4F8F4]">
                        <tr class="text-xs font-semibold uppercase tracking-wide text-[#718277]">
                            <th class="px-5 py-4">Metode</th>
                            <th class="px-5 py-4">Jumlah Transaksi</th>
                            <th class="px-5 py-4">Total Pemasukan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EDF1ED]">

                        @forelse($metodePembayaran as $metode)
                        <tr>
                            <td class="px-5 py-4 text-sm font-semibold capitalize text-[#26352D]">
                                {{ str_replace('_', ' ', $metode->metode) }}
                            </td>

                            <td class="px-5 py-4 text-sm text-[#526258]">
                                {{ $metode->jumlah_transaksi }} transaksi
                            </td>

                            <td class="px-5 py-4 text-sm font-semibold text-[#355C4D]">
                                Rp {{ number_format($metode->total_pemasukan, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-5 py-10 text-center text-sm text-[#829087]">
                                Belum ada pembayaran terverifikasi.
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- RIWAYAT PEMBAYARAN --}}
        <div class="overflow-hidden rounded-2xl border border-[#E5EDE6] bg-white shadow-sm">

            <div class="border-b border-[#EDF1ED] p-5">
                <h3 class="font-bold text-[#26352D]">
                    Riwayat Pembayaran
                </h3>

                <p class="mt-1 text-xs text-[#829087]">
                    Daftar pembayaran yang telah diverifikasi.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-[#F4F8F4]">
                        <tr class="text-xs font-semibold uppercase tracking-wide text-[#718277]">
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Kode Transaksi</th>
                            <th class="px-5 py-4">Nama Warga</th>
                            <th class="px-5 py-4">Tanggal Bayar</th>
                            <th class="px-5 py-4">Metode</th>
                            <th class="px-5 py-4">Jumlah</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EDF1ED]">

                        @forelse($riwayatPembayaran as $index => $pembayaran)
                        <tr class="hover:bg-[#FAFCFA]">

                            <td class="px-5 py-4 text-sm text-[#829087]">
                                {{ $riwayatPembayaran->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 text-sm font-semibold text-[#355C4D]">
                                {{ $pembayaran->kode_transaksi }}
                            </td>

                            <td class="px-5 py-4 text-sm text-[#26352D]">
                                {{ $pembayaran->tagihan?->warga?->nama ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-[#526258]">
                                {{ $pembayaran->tanggal_bayar?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-sm capitalize text-[#526258]">
                                {{ str_replace('_', ' ', $pembayaran->metode) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-[#355C4D]">
                                Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-[#829087]">
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#EDF1ED] px-5 py-4">
                {{ $riwayatPembayaran->links() }}
            </div>
        </div>

        {{-- DAFTAR TUNGGAKAN --}}
        <div class="overflow-hidden rounded-2xl border border-[#E5EDE6] bg-white shadow-sm">

            <div class="border-b border-[#EDF1ED] p-5">
                <h3 class="font-bold text-[#26352D]">
                    Daftar Tunggakan Warga
                </h3>

                <p class="mt-1 text-xs text-[#829087]">
                    Tagihan yang statusnya belum lunas.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-[#F4F8F4]">
                        <tr class="text-xs font-semibold uppercase tracking-wide text-[#718277]">
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Nomor Tagihan</th>
                            <th class="px-5 py-4">Nama Warga</th>
                            <th class="px-5 py-4">Jenis Iuran</th>
                            <th class="px-5 py-4">Periode</th>
                            <th class="px-5 py-4">Nominal</th>
                            <th class="px-5 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EDF1ED]">

                        @forelse($tagihanMenunggak as $index => $tagihan)
                        <tr class="hover:bg-[#FAFCFA]">

                            <td class="px-5 py-4 text-sm text-[#829087]">
                                {{ $tagihanMenunggak->firstItem() + $index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-[#355C4D]">
                                {{ $tagihan->nomor_tagihan }}
                            </td>

                            <td class="px-5 py-4 text-sm text-[#26352D]">
                                {{ $tagihan->warga?->nama ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-sm text-[#526258]">
                                {{ $tagihan->iuran?->nama_iuran ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-[#526258]">
                                {{ $tagihan->periode?->format('m/Y') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-[#AF5550]">
                                Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full bg-[#FFF3D9] px-3 py-1.5 text-xs font-semibold text-[#98712D]">
                                    {{ ucfirst(str_replace('_', ' ', $tagihan->status)) }}
                                </span>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-sm text-[#829087]">
                                Tidak ada data tunggakan.
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#EDF1ED] px-5 py-4">
                {{ $tagihanMenunggak->links() }}
            </div>
        </div>

        {{-- AKSI CETAK DAN EKSPOR --}}
        <div class="mt-4 flex gap-2">
            <button type="button" onclick="window.print()"
                class="rounded-xl border border-[#E1E9E2] px-4 py-2 text-sm font-bold text-[#355C4D]">Cetak</button>
            <a href="{{ route('admin.laporan.export', request()->only(['tanggal_mulai', 'tanggal_selesai', 'bulan', 'tahun'])) }}"
                class="rounded-xl bg-[#355C4D] px-4 py-2 text-sm font-bold text-white">Ekspor CSV</a>
        </div>

    </div>
</div>

@endsection