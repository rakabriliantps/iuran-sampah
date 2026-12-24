<?php

namespace App\Services\SahabatSampah;

use App\Models\AiConversation;
use App\Support\HttpClientSslOptions;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Sleep;
use RuntimeException;

class GeminiChatService
{
    private const TRANSIENT_STATUS_CODES = [429, 503];
    private const MAX_RETRIES_PER_MODEL = 2;
    private const BASE_RETRY_DELAY_MS = 1000;
    private const MAX_RETRY_DELAY_MS = 5000;

    public function __construct(private readonly AiDataToolbox $toolbox) {}

    public function ask(AiConversation $conversation, string $message): string
    {
        $apiKey = trim((string) config('services.gemini.api_key'));
        if ($apiKey === '') {
            throw new RuntimeException('Konfigurasi Gemini belum tersedia. Tambahkan GEMINI_API_KEY pada environment aplikasi.');
        }

        $primaryModel = trim((string) config('services.gemini.model', 'gemini-3.5-flash-lite')) ?: 'gemini-3.5-flash-lite';
        $fallbackModels = $this->configuredFallbackModels($primaryModel);
        $baseUrl = rtrim(trim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com')) ?: 'https://generativelanguage.googleapis.com', '/');
        $timeout = max((int) config('services.gemini.timeout', 45), 5);
        $deadline = microtime(true) + $timeout;

        $contents = $conversation->messages()
            ->latest('id')
            ->limit(20)
            ->get()
            ->sortBy('id')
            ->map(fn($item) => [
                'role' => $item->role === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $item->content]],
            ])
            ->values()
            ->all();

        $contents[] = ['role' => 'user', 'parts' => [['text' => $message]]];

        $payload = [
            'systemInstruction' => [
                'role' => 'system',
                'parts' => [['text' => $this->systemInstruction()]],
            ],
            'contents' => $contents,
            'tools' => [['functionDeclarations' => $this->toolDeclarations()]],
            'generationConfig' => [
                'maxOutputTokens' => 2048,
            ],
        ];

        $activeModel = $primaryModel;

        for ($turn = 0; $turn < 4; $turn++) {
            $response = $this->sendWithRetry(
                $baseUrl,
                $activeModel,
                $apiKey,
                $payload,
                $timeout,
                $deadline,
                self::MAX_RETRIES_PER_MODEL
            );

            // Switch to a verified fallback model only on turn 0 before any model thoughtSignature exists.
            if ($turn === 0 && $response->failed() && $this->isTransientStatus($response->status())) {
                foreach ($fallbackModels as $fallbackModel) {
                    if (($deadline - microtime(true)) <= 2.0) {
                        break;
                    }

                    Log::warning('Gemini primary model temporarily unavailable, trying fallback model.', [
                        'primary_model' => $activeModel,
                        'fallback_model' => $fallbackModel,
                        'status' => $response->status(),
                    ]);

                    $fallbackResponse = $this->sendWithRetry(
                        $baseUrl,
                        $fallbackModel,
                        $apiKey,
                        $payload,
                        $timeout,
                        $deadline,
                        0
                    );

                    $response = $fallbackResponse;
                    $activeModel = $fallbackModel;

                    if (!$fallbackResponse->failed() || !$this->isTransientStatus($fallbackResponse->status())) {
                        break;
                    }
                }
            }

            if ($response->failed()) {
                $status = $response->status();
                $details = $response->json('error.message');
                throw new RuntimeException(is_string($details)
                    ? sprintf('Layanan AI (%s) menolak permintaan [HTTP %d]: %s', $activeModel, $status, $details)
                    : sprintf('Layanan AI (%s) sedang tidak tersedia [HTTP %d].', $activeModel, $status));
            }

            $candidate = $response->json('candidates.0');
            $parts = is_array($candidate['content']['parts'] ?? null) ? $candidate['content']['parts'] : [];

            if (!$parts) {
                throw new RuntimeException('Layanan AI tidak menghasilkan jawaban.');
            }

            $functionCalls = [];
            $textParts = [];

            foreach ($parts as $part) {
                if (isset($part['functionCall']) && is_array($part['functionCall'])) {
                    $functionCalls[] = $part['functionCall'];
                }
                if (isset($part['text']) && empty($part['thought'])) {
                    $textParts[] = $part['text'];
                }
            }

            if (!$functionCalls) {
                $text = trim(implode("\n", $textParts));
                if ($text === '') {
                    throw new RuntimeException('Layanan AI tidak menghasilkan teks jawaban.');
                }
                return $text;
            }

            // Preserve original model parts (including thoughtSignature if returned by Gemini)
            // and ensure functionCall.args always serializes as a JSON object (`{}` when empty).
            $normalizedParts = array_map(function ($part) {
                if (is_array($part) && isset($part['functionCall']) && is_array($part['functionCall'])) {
                    $args = $part['functionCall']['args'] ?? [];
                    $part['functionCall']['args'] = (is_array($args) && !empty($args) && !array_is_list($args))
                        ? $args
                        : new \stdClass();
                }
                return $part;
            }, array_values($parts));

            $payload['contents'][] = [
                'role' => 'model',
                'parts' => $normalizedParts,
            ];

            $functionResponses = [];
            foreach ($functionCalls as $call) {
                $name = (string) ($call['name'] ?? '');
                $arguments = is_array($call['args'] ?? null) ? $call['args'] : [];
                $result = $this->toolbox->execute($name, $arguments);
                $functionResponses[] = [
                    'functionResponse' => [
                        'name' => $name,
                        'response' => (!empty($result) && !array_is_list($result))
                            ? $result
                            : new \stdClass(),
                    ],
                ];
            }

            $payload['contents'][] = [
                'role' => 'user',
                'parts' => $functionResponses,
            ];
        }

        throw new RuntimeException('Permintaan membutuhkan terlalu banyak langkah data. Silakan ajukan pertanyaan dengan lebih ringkas.');
    }

    private function sendWithRetry(
        string $baseUrl,
        string $model,
        string $apiKey,
        array $payload,
        int $requestTimeout,
        float $deadline,
        int $maxRetries
    ): Response {
        $url = $baseUrl . '/v1beta/models/' . rawurlencode($model) . ':generateContent';

        for ($attempt = 0; $attempt <= $maxRetries; $attempt++) {
            $remainingSeconds = max(1, (int) ceil($deadline - microtime(true)));

            try {
                $response = Http::withOptions(HttpClientSslOptions::forExternalHttps())
                    ->acceptJson()
                    ->withHeaders(['x-goog-api-key' => $apiKey])
                    ->timeout(min($requestTimeout, $remainingSeconds))
                    ->post($url, $payload);
            } catch (ConnectionException $exception) {
                Log::warning('Koneksi ke Gemini API gagal.', [
                    'model' => $model,
                    'error' => $exception->getMessage(),
                ]);
                throw new RuntimeException('Layanan AI tidak dapat dijangkau atau waktu tunggu habis.');
            }

            if (!$response->failed() || !$this->isTransientStatus($response->status()) || $attempt >= $maxRetries) {
                return $response;
            }

            $delayMs = $this->computeBackoffMs($attempt, $response->header('Retry-After'));
            $remainingBudgetMs = (int) floor(($deadline - microtime(true)) * 1000) - 1000;
            if ($remainingBudgetMs <= 0) {
                return $response;
            }

            $sleepMs = min($delayMs, $remainingBudgetMs);
            Log::warning('Gemini temporary failure, retrying with backoff.', [
                'model' => $model,
                'status' => $response->status(),
                'attempt' => $attempt + 1,
                'delay_ms' => $sleepMs,
            ]);

            Sleep::for($sleepMs)->milliseconds();
        }

        throw new RuntimeException('Layanan AI tidak dapat memproses permintaan.');
    }

    private function isTransientStatus(int $status): bool
    {
        return in_array($status, self::TRANSIENT_STATUS_CODES, true);
    }

    private function computeBackoffMs(int $attempt, ?string $retryAfterHeader): int
    {
        $delayMs = self::BASE_RETRY_DELAY_MS * (2 ** $attempt) + random_int(0, 200);

        if ($retryAfterHeader !== null && ctype_digit(trim($retryAfterHeader))) {
            $retryAfterMs = (int) trim($retryAfterHeader) * 1000;
            if ($retryAfterMs > 0) {
                $delayMs = max($delayMs, $retryAfterMs);
            }
        }

        return min($delayMs, self::MAX_RETRY_DELAY_MS);
    }

    /**
     * @return array<int, string>
     */
    private function configuredFallbackModels(string $primaryModel): array
    {
        $configured = config('services.gemini.fallback_models', []);
        if (is_string($configured)) {
            $configured = explode(',', $configured);
        }
        if (!is_array($configured)) {
            return [];
        }

        $models = [];
        foreach ($configured as $candidate) {
            $name = trim((string) $candidate);
            if ($name !== '' && $name !== $primaryModel && !in_array($name, $models, true)) {
                $models[] = $name;
            }
        }

        return $models;
    }

    private function systemInstruction(): string
    {
        return <<<'TEXT'
Anda adalah Sahabat Sampah, asisten RT Siaga untuk SIPAS.
Berbicara dalam Bahasa Indonesia yang ramah, ringkas, dan akurat.
Pahami maksud pertanyaan bebas, variasi bahasa, typo, singkatan, percakapan lanjutan, dan beberapa permintaan dalam satu pesan.
Gunakan function tool hanya untuk data SIPAS yang dibutuhkan. Jangan menebak nominal, status transaksi, tanggal, laporan, atau kebijakan.
Batas akses: warga hanya boleh menerima data dirinya sendiri; admin hanya boleh menerima data operasional administrasi. Jangan menyebut atau membandingkan data warga lain.
Bedakan fakta database, pengetahuan umum, dan saran/rekomendasi.
Untuk pertanyaan umum yang aman, jawablah berdasarkan pengetahuan umum dan tanpa klaim sebagai data SIPAS.
Untuk pertanyaan berbahaya, tidak jelas, atau memerlukan keahlian khusus, akui keterbatasan dan berikan respons aman.
Jangan mengarang. Jika informasi tidak tersedia, katakan dengan jujur. Jangan menyarankan tindakan ilegal atau manipulasi sistem.
TEXT;
    }

    private function toolDeclarations(): array
    {
        return [
            ['name' => 'get_profile', 'description' => 'Mengambil profil akun sesuai hak akses pengguna saat ini. Tidak mengambil profil pengguna lain.', 'parameters' => ['type' => 'object', 'properties' => new \stdClass()]],
            ['name' => 'get_my_bills', 'description' => 'Mengambil tagihan milik warga yang sedang login. Gunakan untuk tagihan, tunggakan, jatuh tempo, atau periode tertentu.', 'parameters' => ['type' => 'object', 'properties' => ['periode' => ['type' => 'string', 'description' => 'Periode format YYYY-MM, misalnya 2026-12 (atau Desember 2026).']]]],
            ['name' => 'get_my_payments', 'description' => 'Mengambil riwayat pembayaran milik warga yang sedang login.', 'parameters' => ['type' => 'object', 'properties' => ['limit' => ['type' => 'integer', 'description' => 'Jumlah maksimal 1 sampai 20.']]]],
            ['name' => 'get_active_fees', 'description' => 'Mengambil katalog iuran aktif beserta nominal, deskripsi, jatuh tempo, dan cakupan yang tercatat.', 'parameters' => ['type' => 'object', 'properties' => new \stdClass()]],
            ['name' => 'get_admin_overview', 'description' => 'Mengambil ringkasan bulan berjalan untuk admin: jumlah warga aktif, status lunas/belum lunas, dan pendapatan terverifikasi.', 'parameters' => ['type' => 'object', 'properties' => new \stdClass()]],
            ['name' => 'get_admin_payment_summary', 'description' => 'Mengambil ringkasan pembayaran terbaru untuk admin.', 'parameters' => ['type' => 'object', 'properties' => ['limit' => ['type' => 'integer', 'description' => 'Jumlah maksimal 1 sampai 20.']]]],
            ['name' => 'get_admin_unpaid_bills', 'description' => 'Mengambil daftar tagihan warga yang masih belum lunas (belum_bayar, menunggu_verifikasi, atau ditolak) untuk admin.', 'parameters' => ['type' => 'object', 'properties' => ['limit' => ['type' => 'integer', 'description' => 'Jumlah maksimal 1 sampai 25.']]]],
            ['name' => 'get_admin_warga_summary', 'description' => 'Mengambil jumlah total dan status ringkas warga untuk admin.', 'parameters' => ['type' => 'object', 'properties' => new \stdClass()]],
        ];
    }
}
