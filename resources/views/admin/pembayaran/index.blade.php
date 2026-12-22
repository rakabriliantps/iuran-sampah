
@extends('layouts.app')

@section('title', 'Data Pembayaran')
@section('page', 'Data Pembayaran')

@section('content')

<div class="min-h-screen bg-[#F5F8F5] px-5 py-7 lg:px-9">
    <div class="mx-auto max-w-[1500px] space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <div class="mb-2 flex items-center gap-2 text-xs font-semibold tracking-wider text-[#638071]">
                    <span class="h-2 w-2 rounded-full bg-[#355C4D]"></span>
                    PENGELOLAAN ADMINISTRASI
                </div>

                <h1 class="text-2xl font-bold text-[#26352D] lg:text-3xl">
                    Data Pembayaran
                </h1>

                <p class="mt-2 text-sm text-[#77877C]">
                    Kelola, periksa, dan verifikasi pembayaran iuran warga.
                </p>
            </div>
        </div>

        {{-- RINGKASAN --}}
        @if(!empty($midtransIssue))
            <div class="rounded-2xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
                <p class="font-bold">Perhatian Konfigurasi Midtrans</p>
                <p class="mt-1">{{ $midtransIssue }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            @foreach([
                ['Total Pembayaran', $totalPembayaran, 'receipt_long'],
                ['Menunggu Verifikasi', $menungguVerifikasi, 'schedule'],
                ['Terverifikasi', $terverifikasi, 'check_circle'],
                ['Ditolak', $ditolak, 'cancel']
            ] as $stat)

                <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-[#829087]">{{ $stat[0] }}</p>
                            <h2 class="mt-2 text-3xl font-bold text-[#26352D]">
                                {{ $stat[1] }}
                            </h2>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E5F0E7] text-[#355C4D]">
                            <span class="material-symbols-outlined text-2xl">
                                {{ $stat[2] }}
                            </span>
                        </div>
                    </div>
                </div>

            @endforeach

        </div>

        {{-- TABEL PEMBAYARAN --}}
        <div class="overflow-hidden rounded-2xl border border-[#E5EDE6] bg-white shadow-sm">

            {{-- PENCARIAN DAN FILTER --}}
            <div class="flex flex-col justify-between gap-4 border-b border-[#EDF1ED] p-5 lg:flex-row lg:items-center">

                <div>
                    <h3 class="text-base font-bold text-[#26352D]">
                        Daftar Transaksi Pembayaran
                    </h3>
                    <p class="mt-1 text-xs text-[#829087]">
                        Periksa pembayaran yang dikirimkan oleh warga.
                    </p>
                </div>

                <form action="{{ route('admin.pembayaran.index') }}" method="GET"
                    class="flex flex-col gap-2 sm:flex-row">

                    <input id="search-pembayaran" type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari kode atau nama warga..."
                        class="w-full rounded-xl border border-[#E1E9E2] bg-[#FAFCFA] px-4 py-2.5 text-sm outline-none focus:border-[#6B9079] sm:w-64">

                    <select id="status-pembayaran" name="status"
                        class="rounded-xl border border-[#E1E9E2] bg-white px-3 py-2.5 text-sm text-[#526258]">

                        <option value="">Semua Status</option>

                        <option value="menunggu_verifikasi" @selected(request('status') === 'menunggu_verifikasi')>
                            Menunggu Verifikasi
                        </option>

                        <option value="terverifikasi" @selected(request('status') === 'terverifikasi')>
                            Terverifikasi
                        </option>

                        <option value="ditolak" @selected(request('status') === 'ditolak')>
                            Ditolak
                        </option>
                    </select>

                    <button type="submit"
                        class="rounded-xl bg-[#355C4D] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#29483C]">
                        Cari
                    </button>

                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.pembayaran.index') }}"
                            class="rounded-xl border border-[#E1E9E2] px-4 py-2.5 text-center text-sm text-[#708076] hover:bg-gray-50">
                            Reset
                        </a>
                    @endif

                </form>
            </div>

            {{-- ISI TABEL --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-[#F4F8F4]">
                        <tr class="text-xs font-semibold uppercase tracking-wide text-[#718277]">
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Kode Transaksi</th>
                            <th class="px-5 py-4">Warga</th>
                            <th class="px-5 py-4">Tagihan</th>
                            <th class="px-5 py-4">Jumlah Bayar</th>
                            <th class="px-5 py-4">Metode</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EDF1ED]">

                        @forelse($pembayarans as $index => $pembayaran)

                            <tr class="transition hover:bg-[#FAFCFA]">

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-[#829087]">
                                    {{ $pembayarans->firstItem() + $index }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="text-sm font-semibold text-[#355C4D]">
                                        {{ $pembayaran->kode_transaksi }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#829087]">
                                        {{ $pembayaran->tanggal_bayar?->format('d/m/Y') ?? '-' }}
                                    </p>
                                </td>

                                <td class="min-w-[160px] px-5 py-4">
                                    <p class="text-sm font-semibold text-[#26352D]">
                                        {{ $pembayaran->tagihan?->warga?->nama ?? 'Data warga tidak tersedia' }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#829087]">
                                        {{ $pembayaran->tagihan?->warga?->kode_warga ?? '-' }}
                                    </p>
                                </td>

                                <td class="min-w-[160px] px-5 py-4">
                                    <p class="text-sm text-[#526258]">
                                        {{ $pembayaran->tagihan?->nomor_tagihan ?? '-' }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#829087]">
                                        {{ $pembayaran->tagihan?->iuran?->nama_iuran ?? '-' }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-[#26352D]">
                                    Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm capitalize text-[#526258]">
                                    <span class="font-medium">{{ str_replace('_', ' ', $pembayaran->metode) }}</span>
                                    @if($pembayaran->isMidtrans())
                                        <span class="mt-1 inline-block rounded-full bg-[#E8F1FF] px-2 py-0.5 text-[10px] font-semibold normal-case text-[#1D4ED8]">
                                            Midtrans VA
                                        </span>
                                        @if($pembayaran->gateway_va_number)
                                            <p class="mt-1 text-[11px] normal-case text-[#718277]">{{ $pembayaran->gateway_va_number }}</p>
                                        @endif
                                    @else
                                        <span class="mt-1 inline-block rounded-full bg-[#F4F8F4] px-2 py-0.5 text-[10px] font-semibold normal-case text-[#526258]">
                                            Manual
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    @if($pembayaran->status === 'menunggu_verifikasi')
                                        <span class="rounded-full bg-[#FFF3D9] px-3 py-1.5 text-xs font-semibold text-[#98712D]">
                                            Menunggu
                                        </span>

                                    @elseif($pembayaran->status === 'terverifikasi')
                                        <span class="rounded-full bg-[#E6F3E9] px-3 py-1.5 text-xs font-semibold text-[#34754B]">
                                            Terverifikasi
                                        </span>

                                    @else
                                        <span class="rounded-full bg-[#FBEDEC] px-3 py-1.5 text-xs font-semibold text-[#AF5550]">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI PEMBAYARAN --}}
                                <td class="min-w-[190px] px-5 py-4">
                                    <div class="flex flex-col gap-2">

                                        {{-- BUKTI PEMBAYARAN PRIVAT --}}
                                        @if($pembayaran->bukti_pembayaran)
                                            <a
                                                href="{{ route('admin.pembayaran.bukti', $pembayaran) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="text-xs font-semibold text-[#557461] hover:underline">
                                                Lihat Bukti Pembayaran
                                            </a>
                                        @elseif($pembayaran->isMidtrans())
                                            <span class="text-xs text-[#1D4ED8]">
                                                Otomatis via Midtrans
                                            </span>
                                        @else
                                            <span class="text-xs text-[#999]">
                                                Tidak ada bukti
                                            </span>
                                        @endif

                                        {{-- VERIFIKASI DAN PENOLAKAN --}}
                                        @if($pembayaran->isMidtrans())
                                            @if($pembayaran->status === 'menunggu_verifikasi')
                                                <form action="{{ route('admin.pembayaran.sync-midtrans', $pembayaran->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                        class="w-full rounded-lg border border-[#355C4D] bg-white px-3 py-2 text-xs font-semibold text-[#355C4D] hover:bg-[#F4F8F4]">
                                                        Sinkronkan Midtrans
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-[#829087]">
                                                    Diproses otomatis oleh Midtrans
                                                </span>
                                            @endif
                                        @elseif($pembayaran->status === 'menunggu_verifikasi')

                                            <form
                                                action="{{ route('admin.pembayaran.verifikasi', $pembayaran->id) }}"
                                                method="POST"
                                                data-confirm-form="verifikasi-confirm-modal">
                                                @csrf

                                                <button type="submit"
                                                    class="w-full rounded-lg bg-[#355C4D] px-3 py-2 text-xs font-semibold text-white hover:bg-[#29483C]">
                                                    Verifikasi
                                                </button>
                                            </form>

                                            <form
                                                action="{{ route('admin.pembayaran.tolak', $pembayaran->id) }}"
                                                method="POST"
                                                data-confirm-form="tolak-confirm-modal">
                                                @csrf

                                                <textarea
                                                    id="catatan-tolak-{{ $pembayaran->id }}"
                                                    name="catatan"
                                                    required
                                                    maxlength="500"
                                                    rows="2"
                                                    placeholder="Alasan penolakan"
                                                    class="mb-2 w-full rounded-lg border border-[#E1E9E2] px-3 py-2 text-xs"></textarea>

                                                <button type="submit"
                                                    class="w-full rounded-lg bg-[#FBEDEC] px-3 py-2 text-xs font-semibold text-[#AF5550] hover:bg-[#F5DAD8]">
                                                    Tolak
                                                </button>
                                            </form>

                                        @else
                                            <span class="text-xs text-[#829087]">
                                                Sudah diproses
                                            </span>
                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">
                                    <x-empty-state
                                        icon="receipt_long"
                                        title="Belum Ada Data Pembayaran"
                                        description="Transaksi pembayaran warga akan tampil di halaman ini." />
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="flex flex-col justify-between gap-3 border-t border-[#EDF1ED] px-5 py-4 sm:flex-row sm:items-center">
                <p class="text-xs text-[#829087]">
                    Menampilkan {{ $pembayarans->count() }}
                    dari {{ $pembayarans->total() }} transaksi.
                </p>

                <div>
                    {{ $pembayarans->links() }}
                </div>
            </div>

        </div>

        {{-- MODAL KONFIRMASI --}}
        <x-confirm-modal
            id="verifikasi-confirm-modal"
            title="Verifikasi Pembayaran?"
            message="Pembayaran akan ditandai terverifikasi dan tagihan akan menjadi lunas."
            confirmLabel="Verifikasi" />

        <x-confirm-modal
            id="tolak-confirm-modal"
            title="Tolak Pembayaran?"
            message="Pembayaran ditolak dan tagihan tidak akan menjadi lunas. Pastikan alasan penolakan sudah diisi."
            confirmLabel="Tolak Pembayaran" />

    </div>
</div>
@endsection

