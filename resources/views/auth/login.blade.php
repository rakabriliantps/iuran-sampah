<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIPAS</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sipas-design-system.css') }}">
    <script src="{{ asset('js/sipas-icons.js') }}" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"
        rel="stylesheet">
</head>

<body class="auth-page">

    <div class="auth-wrapper">

        <div class="auth-brand">
            <div class="auth-logo">♻</div>
            <h1>SIPAS</h1>
            <p>Sistem Informasi Pengelolaan Iuran Sampah</p>
        </div>

        <div class="auth-card">

            <div class="auth-heading">
                <span>SELAMAT DATANG</span>
                <h2>Masuk ke Akun Anda</h2>
                <p>Silakan masuk untuk mengakses layanan SIPAS.</p>
            </div>

            @if ($errors->any())
            <div class="auth-error">
                @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form id="loginForm" action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="Masukkan email Anda" autocomplete="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" placeholder="Masukkan password"
                            autocomplete="current-password" required>
                        <button type="button" id="togglePassword" class="password-toggle"
                            aria-label="Tampilkan password" aria-pressed="false">
                            <svg id="togglePasswordIcon" aria-hidden="true" width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path>
                                <circle cx="12" cy="12" r="2.5"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <label class="remember-option">
                    <input type="checkbox" name="remember" value="1">
                    Ingat saya
                </label>

                <button type="submit" id="loginButton" class="login-button">
                    <span id="loginButtonText">Masuk ke Dashboard</span>
                    <span id="loginButtonLoading" class="login-loading" aria-hidden="true" hidden>Memproses...</span>
                </button>

            </form>

        </div>

        <p class="auth-footer">
            © {{ date('Y') }} SIPAS. Hak cipta dilindungi.
        </p>

    </div>

    @include('components.toast', ['showErrors' => false])

    {{-- Pesan sukses ditampilkan melalui komponen Toast. --}}

    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const togglePasswordIcon = document.getElementById('togglePasswordIcon');
        const loginForm = document.getElementById('loginForm');
        const loginButton = document.getElementById('loginButton');
        const loginButtonText = document.getElementById('loginButtonText');
        const loginButtonLoading = document.getElementById('loginButtonLoading');

        togglePassword?.addEventListener('click', function() {
            const showPassword = passwordInput.type === 'password';
            passwordInput.type = showPassword ? 'text' : 'password';
            togglePassword.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
            togglePassword.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
            togglePasswordIcon.innerHTML = showPassword ?
                '<path d="M3 3l18 18"></path><path d="M10.6 6.2A10.8 10.8 0 0 1 12 6c6.5 0 10 6 10 6a15.5 15.5 0 0 1-2.1 2.7"></path><path d="M6.2 8.2C3.5 10 2 12 2 12s3.5 6 10 6c1.1 0 2.1-.2 3-.5"></path>' :
                '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path><circle cx="12" cy="12" r="2.5"></circle>';
            passwordInput.focus();
        });

        loginForm?.addEventListener('submit', function() {
            if (!loginForm.checkValidity()) {
                return;
            }

            loginButton.disabled = true;
            loginButton.setAttribute('aria-busy', 'true');
            loginButtonText.hidden = true;
            loginButtonLoading.hidden = false;
        });
    </script>

</body>

</html>