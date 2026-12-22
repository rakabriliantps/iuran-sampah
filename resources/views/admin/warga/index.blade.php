@extends('layouts.app')

@section('title', 'Data Warga')
@section('page', 'Data Warga')

@section('content')

<div class="min-h-screen bg-[#F5F8F5] px-5 py-7 lg:px-9">

    <div class="mx-auto max-w-[1500px] space-y-6">

        {{-- HEADER HALAMAN --}}
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">

            <div>
                <div class="mb-2 flex items-center gap-2 text-xs font-semibold tracking-wider text-[#638071]">
                    <span class="h-2 w-2 rounded-full bg-[#355C4D]"></span>
                    PENGELOLAAN ADMINISTRASI
                </div>

                <h1 class="text-2xl font-bold tracking-tight text-[#26352D] lg:text-3xl">
                    Data Warga
                </h1>

                <p class="mt-2 text-sm text-[#77877C]">
                    Kelola data kepala keluarga dan informasi warga lingkungan.
                </p>
            </div>

            <a href="{{ route('admin.warga.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#355C4D] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#29483C]">

                <span class="material-symbols-outlined text-xl">person_add</span>
                Tambah Warga

            </a>

        </div>

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#829087]">Total Warga Terdaftar</p>

                        <h2 class="mt-2 text-3xl font-bold text-[#26352D]">
                            {{ $wargas->total() }}
                        </h2>

                        <p class="mt-1 text-xs text-[#829087]">
                            Seluruh data warga
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E5F0E7] text-[#355C4D]">
                        <span class="material-symbols-outlined text-2xl">groups</span>
                    </div>
                </div>

            </div>

            <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#829087]">Data Ditampilkan</p>

                        <h2 class="mt-2 text-3xl font-bold text-[#26352D]">
                            {{ $wargas->count() }}
                        </h2>

                        <p class="mt-1 text-xs text-[#829087]">
                            Pada halaman ini
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#F2EFE5] text-[#8C7548]">
                        <span class="material-symbols-outlined text-2xl">list_alt</span>
                    </div>
                </div>

            </div>

        </div>

        {{-- TABEL DATA WARGA --}}
        <div class="overflow-hidden rounded-2xl border border-[#E5EDE6] bg-white shadow-sm">

            {{-- HEADER TABEL --}}
            <div class="flex flex-col justify-between gap-4 border-b border-[#EDF1ED] p-5 md:flex-row md:items-center">

                <div>
                    <h3 class="text-base font-bold text-[#26352D]">
                        Daftar Warga
                    </h3>

                    <p class="mt-1 text-xs text-[#829087]">
                        Informasi warga yang terdaftar dalam sistem SIPAS.
                    </p>
                </div>

                <form action="{{ route('admin.warga.index') }}" method="GET" class="flex flex-col gap-2 sm:flex-row">

                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-lg text-[#8A9A8E]">
                            search
                        </span>

                        <input id="search-warga" type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama atau kode warga..."
                            class="w-full rounded-xl border border-[#E1E9E2] bg-[#FAFCFA] py-2.5 pl-10 pr-4 text-sm text-[#26352D] outline-none transition focus:border-[#6B9079] sm:w-72">
                    </div>

                    <button type="submit"
                        class="rounded-xl bg-[#E8F0E8] px-4 py-2.5 text-sm font-semibold text-[#355C4D] transition hover:bg-[#DCE9DE]">
                        Cari
                    </button>

                    @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.warga.index') }}"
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
                            <th class="px-5 py-4">Kode Warga</th>
                            <th class="px-5 py-4">Nama Warga</th>
                            <th class="px-5 py-4">Alamat</th>
                            <th class="px-5 py-4">Kontak</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-[#EDF1ED]">

                        @forelse($wargas as $index => $warga)

                        <tr class="transition hover:bg-[#FAFCFA]">

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-[#829087]">
                                {{ $wargas->firstItem() + $index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-lg bg-[#EDF4EE] px-3 py-1.5 text-xs font-semibold text-[#355C4D]">
                                    {{ $warga->kode_warga }}
                                </span>
                            </td>

                            <td class="min-w-[170px] px-5 py-4">

                                <p class="text-sm font-semibold text-[#26352D]">
                                    {{ $warga->nama }}
                                </p>

                                <p class="mt-1 text-xs text-[#8A998F]">
                                    {{ $warga->user?->email ?? 'Belum memiliki akun' }}
                                </p>

                            </td>

                            <td class="min-w-[180px] px-5 py-4">

                                <p class="text-sm text-[#526258]">
                                    {{ $warga->alamat }}
                                </p>

                                <p class="mt-1 text-xs text-[#8A998F]">
                                    RT {{ $warga->rt ?? '-' }}
                                    / RW {{ $warga->rw ?? '-' }}
                                </p>

                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-[#526258]">
                                {{ $warga->no_telepon ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">

                                @if($warga->status === 'aktif')

                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#E6F3E9] px-3 py-1.5 text-xs font-semibold text-[#34754B]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#4C9866]"></span>
                                    Aktif
                                </span>

                                @else

                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#F1F0EC] px-3 py-1.5 text-xs font-semibold text-[#827B68]">
                                    Nonaktif
                                </span>

                                @endif

                            </td>

                            <td class="whitespace-nowrap px-5 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.warga.edit', $warga->id) }}" title="Edit warga"
                                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#EDF3EE] text-[#355C4D] transition hover:bg-[#DCE9DE]">

                                        <span class="material-symbols-outlined text-lg">edit</span>

                                    </a>

                                    <form action="{{ route('admin.warga.destroy', $warga->id) }}" method="POST" data-confirm-form="warga-confirm-modal">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" title="Hapus warga"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#FBEDEC] text-[#AF5550] transition hover:bg-[#F5DAD8]">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="7" class="px-5 py-16 text-center">

                                <x-empty-state
                                    icon="groups"
                                    title="Belum Ada Data Warga"
                                    description="Silakan tambahkan data warga untuk mulai menggunakan fitur ini." />
                                <a href="{{ route('admin.warga.create') }}"
                                    class="mt-3 inline-flex items-center gap-2 rounded-xl bg-[#355C4D] px-5 py-3 text-xs font-semibold text-white hover:bg-[#29483C]">
                                    <span class="material-symbols-outlined text-lg">person_add</span>
                                    Tambah Warga
                                </a>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div
                class="flex flex-col justify-between gap-3 border-t border-[#EDF1ED] px-5 py-4 sm:flex-row sm:items-center">

                <p class="text-xs text-[#829087]">
                    Menampilkan {{ $wargas->count() }}
                    dari {{ $wargas->total() }} warga.
                </p>

                <div>
                    {{ $wargas->links() }}
                </div>

            </div>

        </div>

    </div>

</div>

<x-confirm-modal
    id="warga-confirm-modal"
    title="Hapus Data Warga?"
    message="Warga yang masih memiliki tagihan tidak dapat dihapus dan statusnya harus dinonaktifkan."
    confirmLabel="Hapus Warga" />

@endsection