@extends('layouts.app')

@section('title', 'Data Iuran')
@section('page', 'Data Iuran')

@section('content')

<div class="min-h-screen bg-[#F5F8F5] px-5 py-7 lg:px-9">

    <div class="mx-auto max-w-[1500px] space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">
            <div>
                <div class="mb-2 flex items-center gap-2 text-xs font-semibold tracking-wider text-[#638071]">
                    <span class="h-2 w-2 rounded-full bg-[#355C4D]"></span>
                    PENGELOLAAN KEUANGAN
                </div>

                <h1 class="text-2xl font-bold text-[#26352D] lg:text-3xl">
                    Data Iuran
                </h1>

                <p class="mt-2 text-sm text-[#77877C]">
                    Kelola periode, nominal, dan ketentuan iuran sampah warga.
                </p>
            </div>

            <a href="{{ route('admin.iuran.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#355C4D] px-5 py-3 text-sm font-semibold text-white hover:bg-[#29483C]">
                <span class="material-symbols-outlined text-xl">add</span>
                Tambah Iuran
            </a>
        </div>

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm">
                <p class="text-sm text-[#829087]">Total Periode Iuran</p>
                <h2 class="mt-3 text-3xl font-bold text-[#26352D]">
                    {{ $totalIuran }}
                </h2>
                <p class="mt-1 text-xs text-[#829087]">Seluruh data iuran</p>
            </div>

            <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm">
                <p class="text-sm text-[#829087]">Iuran Aktif</p>
                <h2 class="mt-3 text-3xl font-bold text-[#355C4D]">
                    {{ $aktifIuran }}
                </h2>
                <p class="mt-1 text-xs text-[#829087]">Iuran yang diaktifkan</p>
            </div>

            <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm">
                <p class="text-sm text-[#829087]">Iuran Nonaktif</p>
                <h2 class="mt-3 text-3xl font-bold text-[#98723C]">
                    {{ $nonaktifIuran }}
                </h2>
                <p class="mt-1 text-xs text-[#829087]">Iuran yang dinonaktifkan</p>
            </div>

        </div>

        {{-- TABEL IURAN --}}
        <div class="overflow-hidden rounded-2xl border border-[#E5EDE6] bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-4 border-b border-[#EDF1ED] p-5 md:flex-row md:items-center">

                <div>
                    <h3 class="text-base font-bold text-[#26352D]">
                        Daftar Periode Iuran
                    </h3>
                    <p class="mt-1 text-xs text-[#829087]">
                        Informasi tarif dan periode iuran lingkungan.
                    </p>
                </div>

                <form action="{{ route('admin.iuran.index') }}" method="GET" class="flex flex-col gap-2 sm:flex-row">

                    <input id="search-iuran" type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama iuran..."
                        class="w-full rounded-xl border border-[#E1E9E2] bg-[#FAFCFA] px-4 py-2.5 text-sm outline-none focus:border-[#638071] sm:w-56">

                    <select id="status-iuran" name="status"
                        class="rounded-xl border border-[#E1E9E2] bg-[#FAFCFA] px-4 py-2.5 text-sm outline-none focus:border-[#638071]">
                        <option value="">Semua Status</option>
                        <option value="aktif" @selected(request('status')==='aktif' )>Aktif</option>
                        <option value="nonaktif" @selected(request('status')==='nonaktif' )>Nonaktif</option>
                    </select>

                    <button type="submit"
                        class="rounded-xl bg-[#E8F0E8] px-4 py-2.5 text-sm font-semibold text-[#355C4D]">
                        Cari
                    </button>

                    @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.iuran.index') }}"
                        class="rounded-xl border border-[#E1E9E2] px-4 py-2.5 text-center text-sm text-[#708076]">
                        Reset
                    </a>
                    @endif

                </form>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-[#F4F8F4]">
                        <tr class="text-xs font-semibold uppercase tracking-wide text-[#718277]">
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Nama Iuran</th>
                            <th class="px-5 py-4">Nominal / KK</th>
                            <th class="px-5 py-4">Periode Berlaku</th>
                            <th class="px-5 py-4">Jatuh Tempo</th>
                            <th class="px-5 py-4">Cakupan</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EDF1ED]">

                        @forelse($iurans as $index => $iuran)

                        @php
                        $today = now()->toDateString();

                        $mulai = $iuran->berlaku_mulai?->format('Y-m-d');
                        $akhir = $iuran->berlaku_sampai?->format('Y-m-d');

                        if (!$iuran->aktif) {
                        $statusLabel = 'Nonaktif';
                        $statusClass = 'bg-[#F1F0EC] text-[#827B68]';
                        } elseif ($mulai && $mulai > $today) {
                        $statusLabel = 'Akan Datang';
                        $statusClass = 'bg-[#FDF2DC] text-[#98723C]';
                        } elseif ($akhir && $akhir < $today) { $statusLabel='Selesai' ;
                            $statusClass='bg-[#F1F0EC] text-[#827B68]' ; } else { $statusLabel='Aktif Berjalan' ;
                            $statusClass='bg-[#E6F3E9] text-[#34754B]' ; } @endphp <tr
                            class="transition hover:bg-[#FAFCFA]">

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-[#829087]">
                                {{ $iurans->firstItem() + $index }}
                            </td>

                            <td class="min-w-[180px] px-5 py-4">
                                <p class="text-sm font-semibold text-[#26352D]">
                                    {{ $iuran->nama_iuran }}
                                </p>
                                <p class="mt-1 text-xs text-[#829087]">
                                    {{ $iuran->deskripsi ?: 'Iuran pengelolaan sampah' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="text-sm font-bold text-[#355C4D]">
                                    Rp{{ number_format($iuran->nominal, 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-xs text-[#526258]">
                                {{ $iuran->berlaku_mulai?->format('d/m/Y') ?? '-' }}
                                <div class="mt-1 text-[#829087]">
                                    s.d. {{ $iuran->berlaku_sampai?->format('d/m/Y') ?? 'Tidak ditentukan' }}
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-xs text-[#526258]">
                                {{ $iuran->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-xs text-[#526258]">
                                {{ $iuran->cakupan ?: 'Semua warga' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span
                                    class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.iuran.edit', $iuran->id) }}" title="Edit iuran"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#EDF3EE] text-[#355C4D] hover:bg-[#DCE9DE]">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>

                                    <form action="{{ route('admin.iuran.destroy', $iuran->id) }}" method="POST" data-confirm-form="iuran-confirm-modal">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" title="Hapus iuran"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#FBEDEC] text-[#AF5550] hover:bg-[#F5DAD8]">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>

                                </div>
                            </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="8" class="px-5 py-16 text-center">

                                    <x-empty-state
                                        icon="receipt_long"
                                        title="Belum Ada Data Iuran"
                                        description="Tambahkan periode iuran untuk mulai mengelola tarif sampah." />
                                    <a href="{{ route('admin.iuran.create') }}"
                                        class="mt-3 inline-flex items-center gap-2 rounded-xl bg-[#355C4D] px-5 py-3 text-xs font-semibold text-white">
                                        <span class="material-symbols-outlined text-lg">add</span>
                                        Tambah Iuran
                                    </a>

                                </td>
                            </tr>

                            @endforelse

                    </tbody>

                </table>

            </div>

            <div
                class="flex flex-col justify-between gap-3 border-t border-[#EDF1ED] px-5 py-4 sm:flex-row sm:items-center">

                <p class="text-xs text-[#829087]">
                    Menampilkan {{ $iurans->count() }} dari {{ $iurans->total() }} data iuran.
                </p>

                {{ $iurans->links() }}

            </div>

        </div>

    </div>

</div>

<x-confirm-modal
    id="iuran-confirm-modal"
    title="Hapus Data Iuran?"
    message="Iuran yang sudah digunakan dalam tagihan tidak dapat dihapus dan sebaiknya dinonaktifkan."
    confirmLabel="Hapus Iuran" />

@endsection