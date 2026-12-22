<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Warga | SIPAS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sipas-design-system.css') }}">
    <script src="{{ asset('js/sipas-icons.js') }}" defer></script>
</head>

<body class="min-h-screen bg-[#f2fcf5] px-4 pt-8 pb-28 font-[Plus_Jakarta_Sans] text-[#151d1a]">
    <main class="mx-auto max-w-3xl rounded-2xl bg-white p-6 shadow-sm sm:p-8">
        <a href="{{ route('warga.dashboard') }}" class="text-sm font-bold text-[#3a6753]">← Kembali ke Dashboard</a>

        <h1 class="mt-5 text-2xl font-extrabold text-[#003629]">Profil Warga</h1>

        @include('components.toast', ['showErrors' => false])

        @if($errors->any())
        <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form action="{{ route('warga.profil.update') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-bold">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="150"
                        class="mt-2 w-full rounded-xl border border-[#c0c9c3] px-4 py-3">
                </div>
                <div>
                    <label for="email" class="block text-sm font-bold">Email Akun</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255"
                        class="mt-2 w-full rounded-xl border border-[#c0c9c3] px-4 py-3">
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-sm font-bold">Alamat</label>
                <textarea id="alamat" name="alamat" required maxlength="500" rows="3"
                    class="mt-2 w-full rounded-xl border border-[#c0c9c3] px-4 py-3">{{ old('alamat', $warga->alamat) }}</textarea>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div><label for="rt" class="block text-sm font-bold">RT</label><input id="rt" type="text" name="rt" value="{{ old('rt', $warga->rt) }}" maxlength="5" class="mt-2 w-full rounded-xl border border-[#c0c9c3] px-4 py-3"></div>
                <div><label for="rw" class="block text-sm font-bold">RW</label><input id="rw" type="text" name="rw" value="{{ old('rw', $warga->rw) }}" maxlength="5" class="mt-2 w-full rounded-xl border border-[#c0c9c3] px-4 py-3"></div>
                <div><label for="no_telepon" class="block text-sm font-bold">Nomor Telepon</label><input id="no_telepon" type="text" name="no_telepon" value="{{ old('no_telepon', $warga->no_telepon) }}" maxlength="20" class="mt-2 w-full rounded-xl border border-[#c0c9c3] px-4 py-3"></div>
            </div>

            <div class="border-t border-[#e1ebe4] pt-5">
                <h2 class="text-lg font-bold text-[#003629]">Ubah Password</h2>
                <p class="mt-1 text-sm text-[#404945]">Kosongkan semua kolom password jika tidak ingin mengubah password.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div><label for="current_password" class="block text-sm font-bold">Password Lama</label><input id="current_password" type="password" name="current_password" autocomplete="current-password" class="mt-2 w-full rounded-xl border border-[#c0c9c3] px-4 py-3"></div>
                    <div><label for="password" class="block text-sm font-bold">Password Baru</label><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-[#c0c9c3] px-4 py-3"></div>
                    <div><label for="password_confirmation" class="block text-sm font-bold">Konfirmasi</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-[#c0c9c3] px-4 py-3"></div>
                </div>
            </div>

            <button type="submit" class="w-full rounded-xl bg-[#003629] px-4 py-3 font-bold text-white">Simpan Profil</button>
        </form>
    </main>

    @include('components.sahabat-sampah')
</body>

</html>