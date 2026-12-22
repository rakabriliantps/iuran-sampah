<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bayar Tagihan | SIPAS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sipas-design-system.css') }}">
    <script src="{{ asset('js/sipas-icons.js') }}" defer></script>
</head>

<body class="min-h-screen bg-[#f2fcf5] px-4 pt-8 pb-28 font-[Plus_Jakarta_Sans] text-[#151d1a]">
    @include('components.toast', ['showErrors' => false])

    <main class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm sm:p-8">
        <a href="{{ route('warga.dashboard') }}" class="text-sm font-bold text-[#3a6753]">← Kembali ke Dashboard</a>

        <h1 class="mt-5 text-2xl font-extrabold text-[#003629]">Kirim Pembayaran</h1>

        <div class="mt-5 grid grid-cols-1 gap-3 rounded-xl bg-[#ecf6ef] p-4 sm:grid-cols-2">
            <div>
                <p class="text-xs text-[#404945]">Tagihan</p>
                <p class="font-bold">{{ $tagihan->nomor_tagihan }}</p>
            </div>
            <div>
                <p class="text-xs text-[#404945]">Jenis Iuran</p>
                <p class="font-bold">{{ $tagihan->iuran?->nama_iuran ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-[#404945]">Periode</p>
                <p class="font-bold">{{ $tagihan->periode?->translatedFormat('F Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-[#404945]">Nominal</p>
                <p class="text-xl font-extrabold text-[#003629]">Rp{{ number_format($tagihan->nominal, 0, ',', '.') }}</p>
            </div>
        </div>

        @if($errors->any())
        <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form action="{{ route('warga.pembayaran.store', $tagihan) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="jumlah_bayar" class="block text-sm font-bold">Jumlah Pembayaran</label>
                <input id="jumlah_bayar" type="number" name="jumlah_bayar" min="1" value="{{ old('jumlah_bayar', $tagihan->nominal) }}" required
                    class="mt-2 w-full rounded-xl border border-[#c0c9c3] px-4 py-3 outline-none focus:border-[#3a6753]">
            </div>

            <div>
                <fieldset>
                    <legend class="block text-sm font-bold">Metode Pembayaran</legend>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2" id="metode-options">
                        <label class="payment-method-option">
                            <input type="radio" name="metode" value="tunai" @checked(old('metode', 'transfer') === 'tunai')>
                            <span class="payment-method-card">
                                <span class="payment-method-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="6" width="18" height="12" rx="2"></rect>
                                        <circle cx="12" cy="12" r="2.5"></circle>
                                        <path d="M6 9h2M16 15h2"></path>
                                    </svg>
                                </span>
                                <span><strong>Tunai</strong><small>Bayar langsung &amp; diverifikasi Admin</small></span>
                            </span>
                        </label>
                        <label class="payment-method-option">
                            <input type="radio" name="metode" value="transfer" @checked(old('metode', 'transfer') === 'transfer')>
                            <span class="payment-method-card">
                                <span class="payment-method-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 10h18M5 10v8M9 10v8M15 10v8M19 10v8M3 18h18M12 3l9 5H3l9-5Z"></path>
                                    </svg>
                                </span>
                                <span><strong>Transfer</strong><small>Virtual Account via Midtrans</small></span>
                            </span>
                        </label>
                    </div>
                </fieldset>
            </div>

            @php
                $midtransConfigured = app(\App\Services\Payment\MidtransService::class)->isReady();
            @endphp

            <section id="payment-instruction-panel" class="rounded-2xl border border-[#dbe5de] bg-[#f9fcfa] p-4 sm:p-5" aria-live="polite">
                <div id="guide-transfer" class="space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-[#3a6753]">Pembayaran Transfer via Midtrans</p>
                            <p class="mt-1 text-sm font-bold text-[#003629]">Virtual Account Otomatis (BCA, BNI, BRI, Mandiri, Permata)</p>
                        </div>
                        <span class="rounded-full bg-[#bceed4] px-3 py-1 text-xs font-bold text-[#003629]">Rp{{ number_format($tagihan->nominal, 0, ',', '.') }}</span>
                    </div>
                    <p class="text-xs leading-5 text-[#404945]">
                        Setelah menekan tombol <strong>Lanjut ke Pembayaran</strong>, Anda akan diarahkan ke jendela pembayaran Midtrans untuk memilih bank dan mendapatkan nomor Virtual Account. Verifikasi dilakukan otomatis oleh sistem setelah pembayaran berhasil.
                    </p>
                    @if(!$midtransConfigured)
                        <p class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs font-semibold text-amber-800">
                            Pembayaran Transfer online melalui Midtrans belum diaktifkan oleh Admin. Untuk sementara silakan gunakan metode <strong>Tunai</strong>.
                        </p>
                    @endif
                </div>

                <div id="guide-tunai" class="hidden space-y-2 text-xs leading-5 text-[#404945]">
                    <p class="font-bold uppercase tracking-wider text-[#3a6753]">Panduan Pembayaran Tunai</p>
                    <p>Serahkan pembayaran sebesar <strong>Rp{{ number_format($tagihan->nominal, 0, ',', '.') }}</strong> secara langsung kepada Pengurus/Bendahara RT. Admin akan memverifikasi pembayaran Anda secara manual. Unggah foto kuitansi bersifat opsional.</p>
                </div>
            </section>

            <div id="bukti-wrapper">
                <label for="bukti_pembayaran" class="block text-sm font-bold">Bukti Pembayaran (Opsional untuk Tunai)</label>
                <input id="bukti_pembayaran" type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf"
                    class="mt-2 w-full rounded-xl border border-[#c0c9c3] px-4 py-3">
                <p id="bukti-helper" class="mt-2 text-xs text-[#404945]">JPG, PNG, atau PDF. Maksimal 2 MB.</p>
            </div>

            <button id="submit-pembayaran-btn" type="submit" class="w-full rounded-xl bg-[#003629] px-4 py-3 font-bold text-white hover:bg-[#1b4d3e]">
                Lanjut ke Pembayaran
            </button>
        </form>
    </main>

    @include('components.sahabat-sampah')

    <script>
        (() => {
            const radios = document.querySelectorAll('input[name="metode"]');
            const guides = {
                transfer: document.getElementById('guide-transfer'),
                tunai: document.getElementById('guide-tunai'),
            };
            const proofWrapper = document.getElementById('bukti-wrapper');
            const submitButton = document.getElementById('submit-pembayaran-btn');

            const syncPaymentMethod = () => {
                const selected = document.querySelector('input[name="metode"]:checked')?.value || 'transfer';
                Object.entries(guides).forEach(([key, el]) => {
                    if (el) el.classList.toggle('hidden', key !== selected);
                });

                if (proofWrapper) {
                    proofWrapper.classList.toggle('hidden', selected === 'transfer');
                }

                if (submitButton) {
                    submitButton.textContent = selected === 'transfer'
                        ? 'Lanjut ke Pembayaran Midtrans'
                        : 'Kirim Pembayaran Tunai';
                }
            };

            radios.forEach((radio) => radio.addEventListener('change', syncPaymentMethod));
            syncPaymentMethod();
        })();
    </script>
</body>

</html>
