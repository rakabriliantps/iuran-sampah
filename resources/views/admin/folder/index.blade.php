@extends('layouts.app')

@section('title', 'Profil Admin')
@section('page', 'Profil')

@section('content')

<div class="min-h-screen bg-[#F5F8F5] px-5 py-7 lg:px-9">
    <div class="mx-auto max-w-[1100px] space-y-6">

        {{-- HEADER --}}
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs font-semibold tracking-wider text-[#638071]">
                <span class="h-2 w-2 rounded-full bg-[#355C4D]"></span>
                PENGATURAN AKUN
            </div>

            <h1 class="text-2xl font-bold text-[#26352D] lg:text-3xl">
                Profil Admin
            </h1>

            <p class="mt-2 text-sm text-[#77877C]">
                Kelola informasi akun dan keamanan profil administrator.
            </p>
        </div>

        {{-- NOTIFIKASI VALIDASI --}}
        @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="mb-2 text-sm font-semibold text-red-700">
                Periksa kembali data berikut:
            </p>

            <ul class="list-inside list-disc text-sm text-red-600">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- INFORMASI PROFIL --}}
        <div class="overflow-hidden rounded-2xl border border-[#E5EDE6] bg-white shadow-sm">

            <div class="border-b border-[#EDF1ED] p-6">
                <h2 class="font-bold text-[#26352D]">
                    Informasi Akun
                </h2>

                <p class="mt-1 text-xs text-[#829087]">
                    Perbarui informasi dasar administrator SIPAS.
                </p>
            </div>

            <form action="{{ route('admin.profil.update') }}" method="POST" class="space-y-6 p-6">

                @csrf
                @method('PUT')

                {{-- AVATAR --}}
                <div class="flex items-center gap-4">
                    <div
                        class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#355C4D] text-2xl font-bold text-white">
                        {{ strtoupper(substr($admin->name, 0, 1)) }}
                    </div>

                    <div>
                        <h3 class="font-bold text-[#26352D]">
                            {{ $admin->name }}
                        </h3>

                        <p class="mt-1 text-sm text-[#829087]">
                            Administrator SIPAS
                        </p>

                        <span
                            class="mt-2 inline-block rounded-full bg-[#E5F0E7] px-3 py-1 text-xs font-semibold text-[#355C4D]">
                            Admin
                        </span>
                    </div>
                </div>

                <div class="border-t border-[#EDF1ED]"></div>

                {{-- NAMA --}}
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-[#526258]">
                        Nama Lengkap
                    </label>

                    <input type="text" id="name" name="name" value="{{ old('name', $admin->name) }}" required
                        class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none transition focus:border-[#6B9079] focus:ring-2 focus:ring-[#DDE8DE]">

                    @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-[#526258]">
                        Alamat Email
                    </label>

                    <input type="email" id="email" name="email" value="{{ old('email', $admin->email) }}" required
                        class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none transition focus:border-[#6B9079] focus:ring-2 focus:ring-[#DDE8DE]">

                    @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PEMBATAS PASSWORD --}}
                <div class="border-t border-[#EDF1ED] pt-5">
                    <h3 class="font-bold text-[#26352D]">
                        Ubah Password
                    </h3>

                    <p class="mt-1 text-xs text-[#829087]">
                        Kosongkan jika tidak ingin mengubah password.
                    </p>
                </div>

                {{-- PASSWORD BARU --}}
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-[#526258]">
                        Password Baru
                    </label>

                    <input type="password" id="password" name="password" autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none transition focus:border-[#6B9079] focus:ring-2 focus:ring-[#DDE8DE]">

                    @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#526258]">
                        Konfirmasi Password Baru
                    </label>

                    <input type="password" id="password_confirmation" name="password_confirmation"
                        autocomplete="new-password" placeholder="Masukkan ulang password baru"
                        class="w-full rounded-xl border border-[#E1E9E2] px-4 py-3 text-sm outline-none transition focus:border-[#6B9079] focus:ring-2 focus:ring-[#DDE8DE]">
                </div>

                {{-- TOMBOL SIMPAN --}}
                <div class="flex flex-col justify-end gap-3 border-t border-[#EDF1ED] pt-5 sm:flex-row">

                    <a href="{{ route('dashboard') }}"
                        class="rounded-xl border border-[#E1E9E2] px-6 py-3 text-center text-sm font-semibold text-[#708076] transition hover:bg-gray-50">
                        Kembali
                    </a>

                    <button type="submit"
                        class="rounded-xl bg-[#355C4D] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#29483C]">
                        Simpan Perubahan
                    </button>

                </div>

            </form>
        </div>

        {{-- INFORMASI KEAMANAN --}}
        <div class="flex gap-3 rounded-2xl border border-[#E5EDE6] bg-[#EAF2EB] p-5">
            <span class="material-symbols-outlined text-[#355C4D]">
                verified_user
            </span>

            <div>
                <h3 class="text-sm font-bold text-[#355C4D]">
                    Keamanan Akun
                </h3>

                <p class="mt-1 text-xs leading-relaxed text-[#638071]">
                    Jaga kerahasiaan password administrator.
                    Gunakan password yang kuat dan jangan membagikannya kepada orang lain.
                </p>
            </div>
        </div>

    </div>
</div>

@endsection