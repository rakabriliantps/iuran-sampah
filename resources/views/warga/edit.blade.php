@extends('layouts.app')

@section('title', 'Edit Warga')
@section('page', 'Edit Warga')

@section('content')

<div class="welcome-header">
    <div>
        <span class="eyebrow">PENGELOLAAN DATA</span>
        <h1>Edit Data Warga</h1>
        <p>Perbarui informasi warga yang terdaftar dalam sistem.</p>
    </div>

    <a href="{{ route('admin.warga.index') }}" class="reset-button">
        ← Kembali
    </a>
</div>

<div class="panel form-panel">

    <div class="panel-header">
        <div>
            <h3>Formulir Perubahan Data Warga</h3>
            <p>Kode warga: {{ $warga->kode_warga }}</p>
        </div>
    </div>

    @if ($errors->any())
    <div class="alert-error">
        <strong>Periksa kembali data Anda:</strong>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.warga.update', $warga->id) }}" method="POST">
        @csrf
        @method('PUT')

        <h4 class="form-section-title">Informasi Identitas Warga</h4>

        <div class="form-grid">

            <div class="form-field">
                <label for="kode_warga">Kode Warga *</label>
                <input type="text" id="kode_warga" name="kode_warga" value="{{ old('kode_warga', $warga->kode_warga) }}"
                    required>
            </div>

            <div class="form-field">
                <label for="nama">Nama Lengkap *</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $warga->nama) }}" required>
            </div>

            <div class="form-field">
                <label for="nik">NIK</label>
                <input type="text" id="nik" name="nik" value="{{ old('nik', $warga->nik) }}" maxlength="16"
                    inputmode="numeric">
            </div>

            <div class="form-field">
                <label for="no_telepon">Nomor Telepon</label>
                <input type="text" id="no_telepon" name="no_telepon"
                    value="{{ old('no_telepon', $warga->no_telepon) }}">
            </div>

            <div class="form-field full-width">
                <label for="alamat">Alamat Lengkap *</label>
                <textarea id="alamat" name="alamat" rows="3" required>{{ old('alamat', $warga->alamat) }}</textarea>
            </div>

            <div class="form-field">
                <label for="rt">RT</label>
                <input type="text" id="rt" name="rt" value="{{ old('rt', $warga->rt) }}" maxlength="5">
            </div>

            <div class="form-field">
                <label for="rw">RW</label>
                <input type="text" id="rw" name="rw" value="{{ old('rw', $warga->rw) }}" maxlength="5">
            </div>

            <div class="form-field">
                <label for="status">Status Warga *</label>
                <select id="status" name="status" required>
                    <option value="aktif" @selected(old('status', $warga->status) === 'aktif')>
                        Aktif
                    </option>

                    <option value="nonaktif" @selected(old('status', $warga->status) === 'nonaktif')>
                        Nonaktif
                    </option>
                </select>
            </div>

        </div>

        <h4 class="form-section-title">Informasi Akun Login</h4>

        <div class="form-grid">

            <div class="form-field full-width">
                <label for="email">Alamat Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email', $warga->user?->email) }}" required>
            </div>

            <div class="form-field">
                <label for="password">Password Baru</label>
                <input type="password" id="password" name="password" placeholder="Kosongkan jika tidak diganti"
                    minlength="8" @required(!$warga->user)
                >
                <small>
                    @if($warga->user)
                    Kosongkan jika password tidak ingin diubah.
                    @else
                    Akun belum tersedia. Masukkan password baru.
                    @endif
                </small>
            </div>

            <div class="form-field">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    placeholder="Ulangi password baru" @required(!$warga->user)
                >
            </div>

        </div>

        <div class="form-actions">
            <a href="{{ route('admin.warga.index') }}" class="reset-button">
                Batal
            </a>

            <button type="submit" class="primary-button">
                Perbarui Data Warga
            </button>
        </div>

    </form>

</div>

@endsection