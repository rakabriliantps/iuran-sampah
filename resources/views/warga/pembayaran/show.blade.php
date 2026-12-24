<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Midtrans | SIPAS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sipas-design-system.css') }}">
    <script src="{{ asset('js/sipas-icons.js') }}" defer></script>
    @if($clientKey !== '')
        <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
    @endif
</head>

<body class="min-h-screen bg-[#f2fcf5] px-4 pt-8 pb-28 font-[Plus_Jakarta_Sans] text-[#151d1a]">
    @include('components.toast', ['showErrors' => false])

    <main class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm sm:p-8">
        <a href="{{ route('warga.dashboard') }}" class="text-sm font-bold text-[#3a6753]">← Kembali ke Dashboard</a>

        <h1 class="mt-5 text-2xl font-extrabold text-[#003629]">Pembayaran Transfer Midtrans</h1>
        <p class="mt-1 text-sm text-[#404945]">Selesaikan pembayaran melalui Virtual Account agar tagihan terverifikasi otomatis.</p>

        <div class="mt-5 grid grid-cols-1 gap-3 rounded-xl bg-[#ecf6ef] p-4 sm:grid-cols-2">
            <div>
                <p class="text-xs text-[#404945]">Kode Transaksi</p>
                <p class="font-bold">{{ $pembayaran->kode_transaksi }}</p>
            </div>
            <div>
                <p class="text-xs text-[#404945]">Tagihan</p>
                <p class="font-bold">{{ $pembayaran->tagihan?->nomor_tagihan }} — {{ $pembayaran->tagihan?->iuran?->nama_iuran }}</p>
            </div>
            <div>
                <p class="text-xs text-[#404945]">Nominal</p>
                <p class="text-xl font-extrabold text-[#003629]">Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-xs text-[#404945]">Status Pembayaran</p>
                <p class="font-bold">{{ ucfirst(str_replace('_', ' ', $pembayaran->status)) }}</p>
                @if($pembayaran->gateway_va_number)
                    <p class="mt-0.5 text-xs text-[#3a6753]">VA: {{ $pembayaran->gateway_va_number }}</p>
                @endif
            </div>
        </div>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            @if($pembayaran->status === 'menunggu_verifikasi' && $pembayaran->gateway_snap_token && $clientKey !== '')
                <button id="pay-midtrans-btn" type="button"
                    class="flex-1 rounded-xl bg-[#003629] px-5 py-3 text-sm font-bold text-white hover:bg-[#1b4d3e]">
                    Pilih Bank &amp; Bayar Sekarang
                </button>
            @endif

            <form id="sync-midtrans-form" action="{{ route('warga.pembayaran.sync', $pembayaran) }}" method="POST" class="flex-1">
                @csrf
                <button type="submit"
                    class="w-full rounded-xl border border-[#3a6753] bg-white px-5 py-3 text-sm font-bold text-[#003629] hover:bg-[#ecf6ef]">
                    Cek Status Pembayaran
                </button>
            </form>
        </div>

        @if($pembayaran->catatan)
            <p class="mt-4 rounded-xl bg-[#f4f8f5] p-3 text-xs text-[#404945]">{{ $pembayaran->catatan }}</p>
        @endif
    </main>

    @include('components.sahabat-sampah')

    @if($pembayaran->status === 'menunggu_verifikasi' && $pembayaran->gateway_snap_token && $clientKey !== '')
        <script>
            (() => {
                const payButton = document.getElementById('pay-midtrans-btn');
                const syncForm = document.getElementById('sync-midtrans-form');
                const snapToken = @json($pembayaran->gateway_snap_token);

                const openSnap = () => {
                    if (typeof window.snap === 'undefined') {
                        alert('Layanan popup Midtrans Snap belum termuat. Periksa koneksi internet Anda lalu muat ulang halaman.');
                        return;
                    }
                    window.snap.pay(snapToken, {
                        onSuccess: () => syncForm?.submit(),
                        onPending: () => syncForm?.submit(),
                        onError: () => syncForm?.submit(),
                        onClose: () => {},
                    });
                };

                payButton?.addEventListener('click', openSnap);
            })();
        </script>
    @endif
</body>

</html>
