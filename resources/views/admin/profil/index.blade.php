@extends('layouts.app')

@section('title', 'Profil Admin')
@section('page', 'Profil Admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Profil Admin
        </h1>
        <p class="text-sm text-gray-600 mt-1">
            Kelola informasi akun dan keamanan profil administrator.
        </p>
    </div>

    @if ($errors->any())
    <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
        <p class="font-semibold mb-2">
            Terjadi kesalahan:
        </p>
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="rounded-xl bg-white shadow-sm border border-gray-200 p-6">

        <form action="{{ route('admin.profil.update') }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-5">
                <label for="name"
                    class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $admin->name) }}"
                    required
                    maxlength="255"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-500 focus:ring-green-500">
            </div>

            <div class="mb-5">
                <label for="email"
                    class="block text-sm font-medium text-gray-700 mb-2">
                    Alamat Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $admin->email) }}"
                    required
                    maxlength="255"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-500 focus:ring-green-500">
            </div>

            <div class="border-t border-gray-200 my-6"></div>

            <h2 class="text-lg font-semibold text-gray-800 mb-2">
                Ubah Password
            </h2>

            <p class="text-sm text-gray-500 mb-5">
                Kosongkan bagian password apabila tidak ingin menggantinya.
            </p>

            <div class="mb-5">
                <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Password Lama</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3">
            </div>

            <div class="mb-5">
                <label for="password"
                    class="block text-sm font-medium text-gray-700 mb-2">
                    Password Baru
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-500 focus:ring-green-500">
            </div>

            <div class="mb-6">
                <label for="password_confirmation"
                    class="block text-sm font-medium text-gray-700 mb-2">
                    Konfirmasi Password Baru
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-500 focus:ring-green-500">
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3">

                <a href="{{ route('dashboard') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Kembali
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>
</div>
@endsection