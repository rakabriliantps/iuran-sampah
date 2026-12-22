@extends('layouts.app')

@section('title', 'Tambah Iuran')
@section('page', 'Tambah Iuran')

@section('content')

<div class="min-h-screen bg-[#F5F8F5] px-5 py-7 lg:px-9">
    <div class="mx-auto max-w-[1050px] space-y-6">

        <div>
            <a href="{{ route('admin.iuran.index') }}"
                class="mb-4 inline-block text-sm text-[#638071] hover:text-[#355C4D]">
                ← Kembali ke Data Iuran
            </a>

            <h1 class="text-2xl font-bold text-[#26352D]">
                Tambah Periode Iuran
            </h1>

            <p class="mt-2 text-sm text-[#77877C]">
                Atur nominal, periode, serta ketentuan iuran sampah.
            </p>
        </div>

        @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.iuran.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="overflow-hidden rounded-2xl border border-[#E5EDE6] bg-white shadow-sm">

                <div class="border-b border-[#EDF1ED] px-6 py-5">
                    <h3 class="font-bold text-[#26352D]">Informasi Iuran</h3>
                    <p class="mt-1 text-xs text-[#829087]">
                        Masukkan informasi dasar jenis iuran yang akan diterapkan.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Nama Iuran *
                        </label>

                        <input type="text" name="nama_iuran" value="{{ old('nama_iuran') }}"
                            placeholder="Contoh: Iuran Sampah Bulanan" minlength="2" maxlength="100" required
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071] @error('nama_iuran') border-red-500 @enderror">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Nominal Iuran per KK *
                        </label>

                        <div
                            class="flex overflow-hidden rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] focus-within:border-[#638071]">
                            <span
                                class="flex items-center border-r border-[#DCE7DD] px-4 text-sm font-semibold text-[#638071]">
                                Rp
                            </span>

                            <input type="number" name="nominal" value="{{ old('nominal') }}" placeholder="15000" min="1"
                                max="100000000" step="1" required class="w-full bg-transparent px-4 py-3 text-sm outline-none">
                        </div>

                        <p class="mt-1 text-xs text-[#829087]">
                            Masukkan nominal dalam rupiah tanpa titik. Pastikan nilai nominal positif.
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Cakupan Wilayah
                        </label>

                        <input type="text" name="cakupan" value="{{ old('cakupan') }}"
                            placeholder="Contoh: Seluruh RT 04 / RW 02" maxlength="180"
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Tanggal Mulai Berlaku
                        </label>

                        <input type="date" name="berlaku_mulai" value="{{ old('berlaku_mulai') }}"
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Tanggal Akhir Berlaku
                        </label>

                        <input type="date" name="berlaku_sampai" value="{{ old('berlaku_sampai') }}"
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Tanggal Jatuh Tempo
                        </label>

                        <input type="date" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo') }}"
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Status Iuran *
                        </label>

                        <select name="aktif" required
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">

                            <option value="1" @selected(old('aktif', '1' )==='1' )>
                                Aktif
                            </option>

                            <option value="0" @selected(old('aktif')==='0' )>
                                Nonaktif
                            </option>

                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Keterangan
                        </label>

                        <textarea name="deskripsi" rows="4" placeholder="Tambahkan keterangan mengenai iuran ini..."
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">{{ old('deskripsi') }}</textarea>
                    </div>

                </div>
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

                <a href="{{ route('admin.iuran.index') }}"
                    class="rounded-xl border border-[#DCE7DD] bg-white px-6 py-3 text-center text-sm font-semibold text-[#526B5B]">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-xl bg-[#355C4D] px-6 py-3 text-sm font-semibold text-white hover:bg-[#29483C]">
                    Simpan Iuran
                </button>

            </div>

        </form>

    </div>
</div>

@endsection