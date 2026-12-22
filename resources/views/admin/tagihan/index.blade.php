@extends('layouts.app')

@section('title', 'Data Tagihan')
@section('page', 'Data Tagihan')

@section('content')
<div class="p-space-lg lg:p-space-xl flex flex-col gap-space-lg max-w-7xl mx-auto w-full">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-space-md">
        <div>
            <h1 class="font-headline-lg text-headline-lg text-primary font-extrabold">Data Tagihan</h1>
            <p class="font-body-md text-on-surface-variant">Generate dan kelola tagihan warga berdasarkan iuran aktif.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
        <div class="sipas-card p-space-md">
            <p class="text-on-surface-variant">Total Tagihan</p>
            <p class="text-headline-md font-bold text-primary">{{ $ringkasan['total'] }}</p>
        </div>
        <div class="sipas-card p-space-md">
            <p class="text-on-surface-variant">Sudah Lunas</p>
            <p class="text-headline-md font-bold text-primary">{{ $ringkasan['lunas'] }}</p>
        </div>
        <div class="sipas-card p-space-md">
            <p class="text-on-surface-variant">Belum Lunas</p>
            <p class="text-headline-md font-bold text-error">{{ $ringkasan['belum_bayar'] }}</p>
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
        <h2 class="font-headline-sm text-primary font-bold mb-space-md">Generate Tagihan</h2>
        <form action="{{ route('admin.tagihan.generate') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-space-md items-end">
            @csrf
            <div>
                <label for="periode_generate" class="block text-label-md text-on-surface-variant mb-1">Periode</label>
                <input id="periode_generate" type="month" name="periode" value="{{ old('periode', request('periode', now()->format('Y-m'))) }}" required
                    class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2">
            </div>
            <div>
                <label for="iuran_generate" class="block text-label-md text-on-surface-variant mb-1">Jenis Iuran</label>
                <select id="iuran_generate" name="iuran_id" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2">
                    <option value="">Semua iuran aktif</option>
                    @foreach($iurans as $iuran)
                    <option value="{{ $iuran->id }}" @selected(old('iuran_id')==$iuran->id)>
                        {{ $iuran->nama_iuran }} - Rp{{ number_format($iuran->nominal, 0, ',', '.') }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="jatuh_tempo_generate" class="block text-label-md text-on-surface-variant mb-1">Jatuh Tempo (Opsional)</label>
                <input id="jatuh_tempo_generate" type="date" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo') }}"
                    class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2">
            </div>
            <button type="submit" class="h-10 rounded-xl bg-primary text-on-primary font-label-md px-space-md hover:bg-primary-container">
                Generate Tagihan
            </button>
        </form>
        @if($errors->any())
        <div class="mt-space-sm text-error font-body-sm">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif
    </div>

    <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
        <form action="{{ route('admin.tagihan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-space-sm mb-space-md">
            <input id="search-tagihan" type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor atau nama warga"
                class="rounded-xl border border-outline-variant bg-surface px-3 py-2">
            <select id="warga-filter-tagihan" name="warga_id" class="rounded-xl border border-outline-variant bg-surface px-3 py-2">
                <option value="">Semua warga</option>
                @foreach($wargas as $warga)
                <option value="{{ $warga->id }}" @selected(request('warga_id')==$warga->id)>{{ $warga->nama }}</option>
                @endforeach
            </select>
            <select id="status-filter-tagihan" name="status" class="rounded-xl border border-outline-variant bg-surface px-3 py-2">
                <option value="">Semua status</option>
                @foreach(['belum_bayar' => 'Belum Bayar', 'menunggu_verifikasi' => 'Menunggu Verifikasi', 'lunas' => 'Lunas', 'ditolak' => 'Ditolak'] as $value => $label)
                <option value="{{ $value }}" @selected(request('status')===$value)>{{ $label }}</option>
                @endforeach
            </select>
            <input id="periode-filter-tagihan" type="month" name="periode" value="{{ request('periode') }}"
                class="rounded-xl border border-outline-variant bg-surface px-3 py-2">
            <button type="submit" class="rounded-xl bg-surface-container-high text-primary font-label-md px-space-md">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low text-on-surface-variant text-label-sm uppercase">
                    <tr>
                        <th class="px-3 py-3">Nomor</th>
                        <th class="px-3 py-3">Warga</th>
                        <th class="px-3 py-3">Iuran</th>
                        <th class="px-3 py-3">Periode</th>
                        <th class="px-3 py-3">Nominal</th>
                        <th class="px-3 py-3">Jatuh Tempo</th>
                        <th class="px-3 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container">
                    @forelse($tagihans as $tagihan)
                    <tr class="text-body-md">
                        <td class="px-3 py-3 font-bold">{{ $tagihan->nomor_tagihan }}</td>
                        <td class="px-3 py-3">{{ $tagihan->warga?->nama ?? '-' }}<br><span class="text-on-surface-variant text-sm">{{ $tagihan->warga?->kode_warga }}</span></td>
                        <td class="px-3 py-3">{{ $tagihan->iuran?->nama_iuran ?? '-' }}</td>
                        <td class="px-3 py-3">{{ $tagihan->periode?->translatedFormat('F Y') }}</td>
                        <td class="px-3 py-3">Rp{{ number_format($tagihan->nominal, 0, ',', '.') }}</td>
                        <td class="px-3 py-3">
                            <form action="{{ route('admin.tagihan.jatuh-tempo.update', $tagihan) }}" method="POST" class="flex gap-1">
                                @csrf
                                @method('PUT')
                                <input id="jatuh-tempo-{{ $tagihan->id }}" type="date" name="tanggal_jatuh_tempo" value="{{ $tagihan->tanggal_jatuh_tempo?->toDateString() }}" required class="rounded-lg border border-outline-variant px-2 py-1 text-sm">
                                <button type="submit" class="rounded-lg bg-surface-container-high px-2 text-primary text-sm">Simpan</button>
                            </form>
                        </td>
                        <td class="px-3 py-3">{{ ucfirst(str_replace('_', ' ', $tagihan->status)) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <x-empty-state
                                icon="receipt_long"
                                title="Belum Ada Data Tagihan"
                                description="Generate tagihan berdasarkan periode dan iuran aktif." />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-space-md">{{ $tagihans->links() }}</div>
    </div>
</div>
@endsection