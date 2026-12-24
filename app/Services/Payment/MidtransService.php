<?php

namespace App\Services\Payment;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Warga;
use App\Support\HttpClientSslOptions;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MidtransService
{
    public function isConfigured(): bool
    {
        return $this->serverKey() !== '' && $this->clientKey() !== '';
    }

    public function configurationIssue(): ?string
    {
        $serverKey = $this->serverKey();
        $clientKey = $this->clientKey();

        if ($serverKey === '' || $clientKey === '') {
            return 'Server Key atau Client Key Midtrans belum diisi.';
        }

        if (str_contains($serverKey, '-client-') || str_contains($clientKey, '-server-')) {
            return 'MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY tertukar. Pastikan Server Key (-server-) dan Client Key (-client-) diisi pada variabel yang tepat.';
        }

        $isProduction = $this->isProduction();
        $hasProdPrefix = str_starts_with($serverKey, 'Mid-server-') || str_starts_with($clientKey, 'Mid-client-');
        $hasSandboxPrefix = str_starts_with($serverKey, 'SB-Mid-server-') || str_starts_with($clientKey, 'SB-Mid-client-');

        if (!$isProduction && $hasProdPrefix) {
            return 'Kunci Midtrans yang terpasang adalah kunci Production (awalan Mid-), sedangkan mode aplikasi masih Sandbox (MIDTRANS_IS_PRODUCTION=false). Untuk pengujian lokal, gunakan kunci Sandbox (awalan SB-Mid-) dari Midtrans Dashboard mode Sandbox.';
        }

        if ($isProduction && $hasSandboxPrefix) {
            return 'Kunci Midtrans yang terpasang adalah kunci Sandbox (awalan SB-Mid-), sedangkan MIDTRANS_IS_PRODUCTION bernilai true.';
        }

        return null;
    }

    public function isReady(): bool
    {
        return $this->configurationIssue() === null;
    }

    public function serverKey(): string
    {
        return trim((string) config('services.midtrans.server_key'));
    }

    public function clientKey(): string
    {
        return trim((string) config('services.midtrans.client_key'));
    }

    public function signingKey(): string
    {
        $signatureKey = trim((string) config('services.midtrans.signature_key'));

        return $signatureKey !== '' ? $signatureKey : $this->serverKey();
    }

    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function snapApiUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function snapJsUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function coreApiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Request a Midtrans Snap token restricted to Bank Transfer / Virtual Account channels.
     *
     * @return array{token: string, redirect_url: ?string}
     */
    public function createSnapTransaction(Pembayaran $pembayaran, Tagihan $tagihan, Warga $warga): array
    {
        if ($issue = $this->configurationIssue()) {
            Log::warning('Midtrans konfigurasi belum valid sebelum membuat transaksi Snap.', [
                'issue' => $issue,
                'is_production' => $this->isProduction(),
            ]);
            throw new RuntimeException($issue);
        }

        $tagihan->loadMissing('iuran');
        $warga->loadMissing('user');

        $itemName = trim(($tagihan->iuran?->nama_iuran ?? 'Iuran Sampah') . ' ' . ($tagihan->periode?->format('Y-m') ?? ''));
        $customerDetails = array_filter([
            'first_name' => $warga->nama,
            'email' => $warga->user?->email,
            'phone' => $warga->no_telepon,
        ], fn($value) => is_string($value) && trim($value) !== '');

        $enabledPayments = config('services.midtrans.enabled_payments', ['bca_va', 'bni_va', 'bri_va', 'permata_va', 'echannel', 'other_va']);

        $payload = [
            'transaction_details' => [
                'order_id' => $pembayaran->kode_transaksi,
                'gross_amount' => (int) $pembayaran->jumlah_bayar,
            ],
            'enabled_payments' => array_values((array) $enabledPayments),
            'item_details' => [[
                'id' => 'TAG-' . $tagihan->id,
                'price' => (int) $pembayaran->jumlah_bayar,
                'quantity' => 1,
                'name' => mb_substr($itemName !== '' ? $itemName : 'Iuran Sampah', 0, 50),
            ]],
            'customer_details' => $customerDetails,
        ];

        $timeout = max((int) config('services.midtrans.timeout', 30), 5);

        try {
            $response = Http::withOptions(HttpClientSslOptions::forExternalHttps())
                ->acceptJson()
                ->asJson()
                ->withBasicAuth($this->serverKey(), '')
                ->timeout($timeout)
                ->post($this->snapApiUrl(), $payload);
        } catch (ConnectionException $exception) {
            Log::warning('Koneksi ke Midtrans Snap API gagal.', [
                'error' => $exception->getMessage(),
                'is_production' => $this->isProduction(),
            ]);
            throw new RuntimeException('Layanan Midtrans tidak dapat dijangkau atau waktu tunggu habis.');
        }

        if ($response->failed()) {
            $errors = $response->json('error_messages');
            $detail = is_array($errors) ? implode(', ', $errors) : $response->json('status_message');
            if (!is_string($detail) || $detail === '') {
                // Respons error Midtrans tidak selalu memakai status_message
                // (mis. 401 {"error":"Unauthorized"} saat Server Key ditolak).
                $detail = (string) ($response->json('error') ?? '');
            }
            if ($detail === '') {
                $detail = substr((string) $response->body(), 0, 200);
            }

            \Illuminate\Support\Facades\Log::warning('Midtrans menolak membuat transaksi Snap.', [
                'http_status' => $response->status(),
                'detail' => $detail,
                'order_id' => $payload['transaction_details']['order_id'],
                'is_production' => $this->isProduction(),
            ]);

            throw new RuntimeException("Midtrans menolak transaksi (HTTP {$response->status()}): {$detail}");
        }

        $token = trim((string) $response->json('token'));
        if ($token === '') {
            throw new RuntimeException('Midtrans tidak mengembalikan Snap token yang valid.');
        }

        return [
            'token' => $token,
            'redirect_url' => $response->json('redirect_url'),
        ];
    }

    /**
     * Fetch latest transaction status directly from Midtrans Core API.
     *
     * @return array<string, mixed>
     */
    public function fetchTransactionStatus(string $orderId): array
    {
        if ($issue = $this->configurationIssue()) {
            Log::warning('Midtrans konfigurasi belum valid sebelum cek status transaksi.', [
                'issue' => $issue,
                'is_production' => $this->isProduction(),
            ]);
            throw new RuntimeException($issue);
        }

        $timeout = max((int) config('services.midtrans.timeout', 30), 5);

        try {
            $response = Http::withOptions(HttpClientSslOptions::forExternalHttps())
                ->acceptJson()
                ->withBasicAuth($this->serverKey(), '')
                ->timeout($timeout)
                ->get($this->coreApiBaseUrl() . '/' . rawurlencode($orderId) . '/status');
        } catch (ConnectionException $exception) {
            Log::warning('Koneksi ke Midtrans Core API gagal.', [
                'error' => $exception->getMessage(),
                'is_production' => $this->isProduction(),
            ]);
            throw new RuntimeException('Tidak dapat terhubung ke Midtrans untuk memeriksa status transaksi.');
        }

        $data = $response->json();
        if ($response->failed() || !is_array($data)) {
            $message = is_array($data) ? ($data['status_message'] ?? $data['error'] ?? null) : null;
            if (!is_string($message) || $message === '') {
                $message = substr((string) $response->body(), 0, 200);
            }
            throw new RuntimeException("Midtrans status check gagal (HTTP {$response->status()}): {$message}");
        }

        return $data;
    }

    public function verifySignature(array $payload): bool
    {
        $signingKey = $this->signingKey();
        if ($signingKey === '') {
            return false;
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $providedSignature = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $providedSignature === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $signingKey);

        return hash_equals($expected, $providedSignature);
    }

    public function applyGatewayStatus(array $payload, bool $requireSignature = true): Pembayaran
    {
        if ($requireSignature && !$this->verifySignature($payload)) {
            throw new RuntimeException('Signature notifikasi Midtrans tidak valid.');
        }

        $orderId = trim((string) ($payload['order_id'] ?? ''));
        $txStatus = strtolower(trim((string) ($payload['transaction_status'] ?? '')));
        $fraudStatus = strtolower(trim((string) ($payload['fraud_status'] ?? '')));

        if ($orderId === '' || $txStatus === '') {
            throw new RuntimeException('Payload status Midtrans tidak lengkap.');
        }

        return DB::transaction(function () use ($orderId, $txStatus, $fraudStatus, $payload) {
            $pembayaran = Pembayaran::where('kode_transaksi', $orderId)
                ->lockForUpdate()
                ->first();

            if (!$pembayaran) {
                throw new RuntimeException('Transaksi pembayaran tidak ditemukan.');
            }

            if (isset($payload['gross_amount'])) {
                $grossAmount = (int) round((float) $payload['gross_amount']);
                if ($grossAmount !== (int) $pembayaran->jumlah_bayar) {
                    throw new RuntimeException('Nominal pembayaran Midtrans tidak sesuai dengan tagihan.');
                }
            }

            $tagihan = Tagihan::whereKey($pembayaran->tagihan_id)
                ->lockForUpdate()
                ->first();

            $vaNumber = $this->extractVaNumber($payload);
            $paymentType = is_string($payload['payment_type'] ?? null)
                ? $payload['payment_type']
                : $pembayaran->gateway_payment_type;
            $gatewayTxId = is_string($payload['transaction_id'] ?? null)
                ? $payload['transaction_id']
                : $pembayaran->gateway_transaction_id;

            // Never downgrade an already verified payment on late/out-of-order notifications.
            if ($pembayaran->status === 'terverifikasi') {
                $pembayaran->update([
                    'gateway_transaction_id' => $gatewayTxId,
                    'gateway_payment_type' => $paymentType,
                    'gateway_va_number' => $vaNumber ?: $pembayaran->gateway_va_number,
                    'gateway_payload' => $payload,
                ]);

                return $pembayaran->fresh('tagihan');
            }

            $updates = [
                'payment_channel' => $pembayaran->payment_channel ?: 'midtrans_va',
                'gateway_transaction_id' => $gatewayTxId,
                'gateway_status' => $txStatus,
                'gateway_payment_type' => $paymentType,
                'gateway_va_number' => $vaNumber ?: $pembayaran->gateway_va_number,
                'gateway_payload' => $payload,
            ];

            if ($txStatus === 'settlement' || ($txStatus === 'capture' && !in_array($fraudStatus, ['challenge', 'deny'], true))) {
                $updates['status'] = 'terverifikasi';
                $updates['tanggal_bayar'] = $pembayaran->tanggal_bayar ?? now();
                $updates['diverifikasi_pada'] = now();
                $updates['catatan'] = 'Terverifikasi otomatis melalui Midtrans (' . ($paymentType ?: 'bank_transfer') . ').';

                if ($tagihan) {
                    $tagihan->update(['status' => 'lunas']);
                }
            } elseif (in_array($txStatus, ['pending', 'capture'], true)) {
                $updates['status'] = 'menunggu_verifikasi';
                if ($tagihan && $tagihan->status !== 'lunas') {
                    $tagihan->update(['status' => 'menunggu_verifikasi']);
                }
            } elseif (in_array($txStatus, ['expire', 'cancel', 'deny', 'failure'], true)) {
                $updates['status'] = 'ditolak';
                $updates['catatan'] = 'Pembayaran Midtrans dibatalkan/kedaluwarsa (' . $txStatus . ').';

                if ($tagihan && $tagihan->status !== 'lunas') {
                    $tagihan->update(['status' => 'belum_bayar']);
                }
            }

            $pembayaran->update($updates);

            return $pembayaran->fresh('tagihan');
        });
    }

    private function extractVaNumber(array $payload): ?string
    {
        if (isset($payload['va_numbers'][0]['va_number'])) {
            $bank = strtoupper((string) ($payload['va_numbers'][0]['bank'] ?? 'VA'));
            return $bank . ' ' . $payload['va_numbers'][0]['va_number'];
        }

        if (!empty($payload['permata_va_number'])) {
            return 'PERMATA ' . $payload['permata_va_number'];
        }

        if (!empty($payload['bill_key']) && !empty($payload['biller_code'])) {
            return 'MANDIRI ' . $payload['biller_code'] . '-' . $payload['bill_key'];
        }

        return null;
    }
}
