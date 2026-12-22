@extends('layouts.app')

@section('title', 'Edit Warga')
@section('page', 'Edit Warga')

@section('content')

<div class="min-h-screen bg-[#F5F8F5] px-5 py-7 lg:px-9">
    <div class="mx-auto max-w-[1100px] space-y-6">

        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="mb-2 text-xs font-semibold tracking-wider text-[#638071]">
                    PENGELOLAAN ADMINISTRASI
                </p>
                <h1 class="text-2xl font-bold text-[#26352D]">
                    Edit Data Warga
                </h1>
                <p class="mt-2 text-sm text-[#77877C]">
                    Perbarui informasi warga yang sudah terdaftar.
                </p>
            </div>

            <a href="{{ route('admin.warga.index') }}"
                class="rounded-xl border border-[#DCE7DD] bg-white px-4 py-3 text-sm font-medium text-[#526B5B]">
                ← Kembali
            </a>
        </div>

        @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <strong>Terdapat kesalahan pada formulir:</strong>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.warga.update', $warga->id) }}" method="POST" class="space-y-5">

            @csrf
            @method('PUT')

            <div class="overflow-hidden rounded-2xl border border-[#E5EDE6] bg-white shadow-sm">

                <div class="border-b border-[#EDF1ED] px-6 py-5">
                    <h3 class="font-bold text-[#26352D]">
                        Informasi Identitas Warga
                    </h3>
                    <p class="mt-1 text-xs text-[#829087]">
                        Kode Warga: {{ $warga->kode_warga }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Kode Warga *
                        </label>
                        <input type="text" name="kode_warga" value="{{ old('kode_warga', $warga->kode_warga) }}"
                            maxlength="30" required
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Nama Lengkap *
                        </label>
                        <input type="text" name="nama" value="{{ old('nama', $warga->nama) }}" required
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            NIK *
                        </label>
                        <input id="nik_edit" type="text" name="nik" value="{{ old('nik', $warga->nik) }}"
                            maxlength="16" minlength="16" inputmode="numeric" pattern="[0-9]{16}" required
                            oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,16); document.getElementById('nik_edit_count').textContent=this.value.length+'/16 digit';"
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071] @error('nik') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-[#829087]">Masukkan 16 digit NIK sesuai KTP.</p>
                        <p id="nik_edit_count" class="mt-1 text-right text-xs font-semibold text-[#829087]">{{ strlen(old('nik', $warga->nik ?? '')) }}/16 digit</p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Nomor Telepon/WhatsApp *
                        </label>
                        <input type="tel" name="no_telepon" value="{{ old('no_telepon', $warga->no_telepon) }}"
                            minlength="10" maxlength="13" inputmode="numeric" required
                            oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,13);"
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071] @error('no_telepon') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-[#829087]">Masukkan nomor HP/WhatsApp 10–13 digit, diawali 08.</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Alamat Lengkap *
                        </label>
                        <textarea name="alamat" rows="3" required
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">{{ old('alamat', $warga->alamat) }}</textarea>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            RT
                        </label>
                        <input type="text" name="rt" value="{{ old('rt', $warga->rt) }}" maxlength="5"
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            RW
                        </label>
                        <input type="text" name="rw" value="{{ old('rw', $warga->rw) }}" maxlength="5"
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Status Warga *
                        </label>
                        <select name="status" required
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">

                            <option value="aktif" @selected(old('status', $warga->status) === 'aktif')>
                                Aktif
                            </option>

                            <option value="nonaktif" @selected(old('status', $warga->status) === 'nonaktif')>
                                Nonaktif
                            </option>

                        </select>
                    </div>

                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#E5EDE6] bg-white shadow-sm">

                <div class="border-b border-[#EDF1ED] px-6 py-5">
                    <h3 class="font-bold text-[#26352D]">
                        Informasi Akun Login
                    </h3>
                    <p class="mt-1 text-xs text-[#829087]">
                        Perbarui email atau password akun warga.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-[#435247]">
                            Email *
                        </label>
                        <input type="email" name="email" value="{{ old('email', $warga->user?->email) }}" required
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">
                    </div>

                    <div>
                        <label for="warga_password" class="mb-2 block text-sm font-semibold text-[#435247]">
                            Password Baru
                        </label>
                        <div class="warga-password-wrapper">
                            <input id="warga_password" type="password" name="password" placeholder="Kosongkan jika tidak diganti" minlength="8"
                                @required(!$warga->user)
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">

                            <button type="button" class="warga-password-toggle" data-password-toggle="warga_password" aria-label="Tampilkan password">
                                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path>
                                    <circle cx="12" cy="12" r="2.5"></circle>
                                </svg>
                            </button>
                        </div>

                        <p class="mt-1 text-xs text-[#829087]">
                            Kosongkan jika password tidak ingin diubah.
                        </p>
                    </div>

                    <div>
                        <label for="warga_password_confirmation" class="mb-2 block text-sm font-semibold text-[#435247]">
                            Konfirmasi Password
                        </label>
                        <div class="warga-password-wrapper">
                            <input id="warga_password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password baru"
                                @required(!$warga->user)
                            class="w-full rounded-xl border border-[#DCE7DD] bg-[#FAFCFA] px-4 py-3 text-sm outline-none focus:border-[#638071]">
                            <button type="button" class="warga-password-toggle" data-password-toggle="warga_password_confirmation" aria-label="Tampilkan konfirmasi password">
                                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path>
                                    <circle cx="12" cy="12" r="2.5"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

                <a href="{{ route('admin.warga.index') }}"
                    class="rounded-xl border border-[#DCE7DD] bg-white px-6 py-3 text-center text-sm font-semibold text-[#526B5B]">
                    Batalkan
                </a>

                <button type="submit"
                    class="rounded-xl bg-[#355C4D] px-6 py-3 text-sm font-semibold text-white hover:bg-[#29483C]">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>
</div>

<script>
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', function() {
            const input = document.getElementById(button.dataset.passwordToggle);
            if (!input) return;

            const showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            button.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');

            const svg = button.querySelector('svg');
            if (svg) {
                svg.innerHTML = showPassword ?
                    '<path d="M3 3l18 18"></path><path d="M10.6 6.2A10.8 10.8 0 0 1 12 6c6.5 0 10 6 10 6a15.5 15.5 0 0 1-2.1 2.7"></path><path d="M6.2 8.2C3.5 10 2 12 2 12s3.5 6 10 6c1.1 0 2.1-.2 3-.5"></path>' :
                    '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path><circle cx="12" cy="12" r="2.5"></circle>';
            }

            input.focus();
        });
    });
</script>
@endsection