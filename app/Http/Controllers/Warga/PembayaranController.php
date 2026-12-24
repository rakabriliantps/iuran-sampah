<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Warga;
use App\Services\Payment\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class PembayaranController extends Controller
{
    private function warga()
    {
        abort_unless(auth()->check() && auth()->user()->role === 'warga', 403);

        $warga = auth()->user()->warga;
        abort_if(!$warga, 403, 'Data profil warga belum tersedia.');

        return $warga;
    }

    private function ensureTagihanOwner(?Tagihan $tagihan, Warga $warga): void
    {
        // Cast both IDs to int so 32-bit/stringified PDO drivers (e.g. WASM phpix) still match cleanly.
        abort_unless($tagihan && (int) $tagihan->warga_id === (int) $warga->id, 403);
    }

    public function create(Tagihan $tagihan): View
    {
        $warga = $this->warga();

        $this->ensureTagihanOwner($tagihan, $warga);
        abort_if($tagihan->status === 'lunas', 404, 'Tagihan sudah lunas.');

        $menunggu = Pembayaran::where('tagihan_id', $tagihan->id)
            ->where('status', 'menunggu_verifikasi')
            ->exists();

        abort_if($menunggu, 409, 'Tagihan ini masih memiliki pembayaran yang menunggu verifikasi.');

        $tagihan->load('iuran');

        return view('warga.pembayaran.create', compact('tagihan'));
    }

    public function store(Request $request, Tagihan $tagihan, MidtransService $midtrans): RedirectResponse
    {
        $warga = $this->warga();

        $this->ensureTagihanOwner($tagihan, $warga);

        $validated = $request->validate([
            'jumlah_bayar' => ['required', 'integer', 'min:1'],
            'metode' => ['required', 'in:tunai,transfer'],
            'bukti_pembayaran' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ]);

        if ((int) $validated['jumlah_bayar'] !== (int) $tagihan->nominal) {
            return back()->withInput()->withErrors([
                'jumlah_bayar' => 'Jumlah pembayaran harus sama dengan nominal tagihan.',
            ]);
        }

        if ($validated['metode'] === 'transfer' && !$midtrans->isReady()) {
            Log::warning('Pembayaran Midtrans dibatalkan karena konfigurasi gateway belum siap.', [
                'issue' => $midtrans->configurationIssue(),
            ]);

            return back()->withInput()->withErrors([
                'metode' => 'Pembayaran Transfer online melalui Midtrans belum siap digunakan saat ini. Silakan gunakan metode Tunai atau hubungi pengurus.',
            ]);
        }

        $buktiPath = null;
        $createdPembayaran = null;

        try {
            DB::transaction(function () use ($request, $tagihan, $warga, $validated, $midtrans, &$buktiPath, &$createdPembayaran) {
                $tagihanData = Tagihan::whereKey($tagihan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_if($tagihanData->status === 'lunas', 409, 'Tagihan sudah lunas.');

                $menunggu = Pembayaran::where('tagihan_id', $tagihanData->id)
                    ->where('status', 'menunggu_verifikasi')
                    ->lockForUpdate()
                    ->exists();

                abort_if($menunggu, 409, 'Pembayaran untuk tagihan ini masih menunggu verifikasi.');

                $isTransfer = $validated['metode'] === 'transfer';

                if (!$isTransfer && $request->hasFile('bukti_pembayaran')) {
                    $buktiPath = $request->file('bukti_pembayaran')
                        ->store('pembayaran', 'local');
                }

                $createdPembayaran = Pembayaran::create([
                    'kode_transaksi' => 'TRX-' . now()->format('Ymd') . '-' . Str::upper(Str::random(8)),
                    'tagihan_id' => $tagihanData->id,
                    'tanggal_bayar' => now(),
                    'jumlah_bayar' => $validated['jumlah_bayar'],
                    'metode' => $validated['metode'],
                    'payment_channel' => $isTransfer ? 'midtrans_va' : 'manual',
                    'gateway_status' => $isTransfer ? 'pending' : null,
                    'status' => 'menunggu_verifikasi',
                    'bukti_pembayaran' => $buktiPath,
                    'catatan' => null,
                    'diverifikasi_oleh' => null,
                    'diverifikasi_pada' => null,
                ]);

                if ($isTransfer) {
                    $snap = $midtrans->createSnapTransaction($createdPembayaran, $tagihanData, $warga);
                    $createdPembayaran->update([
                        'gateway_snap_token' => $snap['token'],
                    ]);
                }

                $tagihanData->update([
                    'status' => 'menunggu_verifikasi',
                ]);
            });
        } catch (Throwable $exception) {
            if ($exception instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
                throw $exception;
            }

            report($exception);

            return back()->withInput()->withErrors([
                'metode' => 'Pembayaran Transfer online belum dapat diproses saat ini. Silakan coba lagi atau gunakan metode Tunai.',
            ]);
        }

        if ($validated['metode'] === 'transfer' && $createdPembayaran) {
            return redirect()
                ->route('warga.pembayaran.show', $createdPembayaran)
                ->with('success', 'Transaksi transfer Midtrans berhasil dibuat. Silakan selesaikan pembayaran.');
        }

        return redirect()
            ->route('warga.dashboard')
            ->with('success', 'Pembayaran tunai berhasil dicatat dan menunggu verifikasi admin.');
    }

    public function show(Pembayaran $pembayaran, MidtransService $midtrans): View
    {
        $warga = $this->warga();
        $pembayaran->load(['tagihan.iuran']);

        $this->ensureTagihanOwner($pembayaran->tagihan, $warga);
        abort_unless($pembayaran->isMidtrans(), 404);

        return view('warga.pembayaran.show', [
            'pembayaran' => $pembayaran,
            'snapJsUrl' => $midtrans->snapJsUrl(),
            'clientKey' => $midtrans->clientKey(),
        ]);
    }

    public function sync(Pembayaran $pembayaran, MidtransService $midtrans): RedirectResponse
    {
        $warga = $this->warga();
        $pembayaran->load('tagihan');

        $this->ensureTagihanOwner($pembayaran->tagihan, $warga);
        abort_unless($pembayaran->isMidtrans(), 404);

        try {
            $statusPayload = $midtrans->fetchTransactionStatus($pembayaran->kode_transaksi);
            $updated = $midtrans->applyGatewayStatus($statusPayload, false);

            $message = match ($updated->status) {
                'terverifikasi' => 'Pembayaran Anda telah terverifikasi otomatis oleh Midtrans dan tagihan sudah lunas.',
                'ditolak' => 'Transaksi Midtrans dibatalkan atau kedaluwarsa. Anda dapat membuat pembayaran baru dari dashboard.',
                default => 'Status transaksi Midtrans masih menunggu pembayaran.',
            };

            return redirect()
                ->route($updated->status === 'terverifikasi' ? 'warga.dashboard' : 'warga.pembayaran.show', $updated->status === 'terverifikasi' ? [] : $updated)
                ->with('success', $message);
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', $exception->getMessage());
        }
    }
}
