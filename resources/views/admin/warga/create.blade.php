@extends('layouts.app')

@section('title', 'Tambah Warga')
@section('page', 'Tambah Warga')

@section('content')

<div class="min-h-screen bg-[#F5F8F5] px-5 py-7 lg:px-9">
    <div class="mx-auto max-w-5xl space-y-6">

        {{-- HEADER --}}
        <div>
            <a href="{{ route('admin.warga.index') }}"
                class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-[#638071] hover:text-[#355C4D]">
                <span class="material-symbols-outlined text-lg">arrow_back</span>
                Kembali ke Data Warga
            </a>

            <h1 class="text-2xl font-bold text-[#26352D] lg:text-3xl">
                Tambah Warga
            </h1>

            <p class="mt-2 text-sm text-[#77877C]">
                Masukkan informasi warga dan buat akun untuk akses sistem SIPAS.
            </p>
        </div>

        {{-- ERROR VALIDASI --}}
        @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- FORM --}}
        <form action="{{ route('admin.warga.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- DATA PRIBADI --}}
            <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm sm:p-7">

                <div class="mb-6 border-b border-[#EDF1ED] pb-4">
                    <h3 class="font-bold text-[#26352D]">
                        Informasi Warga
                    </h3>
                    <p class="mt-1 text-xs text-[#829087]">
                        Lengkapi identitas dan alamat warga.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#526258]">
                            Kode Warga *
                        </label>
                        <input type="text" name="kode_warga" value="{{ old('kode_warga') }}"
                            placeholder="Contoh: WG-001" required
                            class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none focus:border-[#6B9079]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#526258]">
                            Nama Lengkap *
                        </label>
                        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap"
                            required minlength="2" maxlength="150"
                            class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none focus:border-[#6B9079]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#526258]">
                            NIK *
                        </label>
                        <input id="nik_create" type="text" name="nik" value="{{ old('nik') }}" maxlength="16"
                            minlength="16" inputmode="numeric" pattern="[0-9]{16}" autocomplete="off"
                            placeholder="16 digit NIK" required oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,16); document.getElementById('nik_create_count').textContent=this.value.length+'/16 digit';"
                            class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none focus:border-[#6B9079] @error('nik') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-[#829087]">Masukkan 16 digit NIK sesuai KTP.</p>
                        <p id="nik_create_count" class="mt-1 text-right text-xs font-semibold text-[#829087]">{{ strlen(old('nik', '')) }}/16 digit</p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#526258]">
                            Nomor Telepon/WhatsApp *
                        </label>
                        <input id="no_telepon_create" type="tel" name="no_telepon" value="{{ old('no_telepon') }}"
                            minlength="10" maxlength="13" inputmode="numeric" pattern="08[0-9]{8,11}" autocomplete="tel"
                            placeholder="081234567890" required oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,13);"
                            class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none focus:border-[#6B9079] @error('no_telepon') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-[#829087]">Masukkan nomor HP/WhatsApp 10–13 digit, diawali 08. Contoh: 081234567890.</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-[#526258]">
                            Alamat Lengkap *
                        </label>
                        <textarea name="alamat" rows="3" required placeholder="Masukkan alamat lengkap warga"
                            class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none focus:border-[#6B9079]">{{ old('alamat') }}</textarea>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#526258]">
                            RT
                        </label>
                        <input type="text" name="rt" value="{{ old('rt') }}" placeholder="Contoh: 018"
                            class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none focus:border-[#6B9079]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#526258]">
                            RW
                        </label>
                        <input type="text" name="rw" value="{{ old('rw') }}" placeholder="Contoh: 004"
                            class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none focus:border-[#6B9079]">
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-[#526258]">
                            Status Warga *
                        </label>
                        <select name="status" required
                            class="w-full rounded-xl border border-[#E1E9E2] bg-white px-4 py-3 text-sm outline-none focus:border-[#6B9079]">
                            <option value="aktif" @selected(old('status', 'aktif' )==='aktif' )>
                                Aktif
                            </option>
                            <option value="nonaktif" @selected(old('status')==='nonaktif' )>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                </div>
            </div>

            {{-- AKUN LOGIN --}}
            <div class="rounded-2xl border border-[#E5EDE6] bg-white p-5 shadow-sm sm:p-7">

                <div class="mb-6 border-b border-[#EDF1ED] pb-4">
                    <h3 class="font-bold text-[#26352D]">
                        Akun Login Warga
                    </h3>
                    <p class="mt-1 text-xs text-[#829087]">
                        Akun ini digunakan warga untuk masuk ke sistem SIPAS.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-[#526258]">
                            Email *
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com"
                            required
                            class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none focus:border-[#6B9079]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#526258]">
                            Password *
                        </label>
                        <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter"
                            class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none focus:border-[#6B9079]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#526258]">
                            Konfirmasi Password *
                        </label>
                        <input type="password" name="password_confirmation" required minlength="8"
                            placeholder="Ulangi password"
                            class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none focus:border-[#6B9079]">
                    </div>

                </div>
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

                <a href="{{ route('admin.warga.index') }}"
                    class="rounded-xl border border-[#E1E9E2] bg-white px-6 py-3 text-center text-sm font-semibold text-[#708076] hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-xl bg-[#355C4D] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#29483C]">
                    Simpan Data Warga
                </button>

            </div>

        </form>

    </div>
</div>

@endsection