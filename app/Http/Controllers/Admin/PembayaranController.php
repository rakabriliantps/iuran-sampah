<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Services\Payment\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PembayaranController extends Controller
{
    /**
     * Memastikan hanya admin yang dapat mengakses modul pembayaran.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );
    }

/**
 * Menampilkan bukti pembayaran secara privat.
 * Hanya dapat diakses oleh Admin.
 */
public function bukti(Pembayaran $pembayaran)
{
    $this->authorizeAdmin();

    $path = $pembayaran->bukti_pembayaran;

    abort_if(
        !is_string($path) || trim($path) === '' || str_contains($path, '..'),
        404,
        'Bukti pembayaran tidak ditemukan.'
    );

    // Periksa private storage terlebih dahulu,
    // kemudian public storage untuk mendukung file lama.
    $disk = null;

    foreach (['local', 'public'] as $candidate) {
        if (Storage::disk($candidate)->exists($path)) {
            $disk = $candidate;
            break;
        }
    }

    abort_if(
        $disk === null,
        404,
        'File bukti pembayaran tidak ditemukan.'
    );

    $storage = Storage::disk($disk);
    $mime = $storage->mimeType($path);

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'application/pdf' => 'pdf',
    ];

    abort_unless(
        is_string($mime) && isset($allowedTypes[$mime]),
        404,
        'Format bukti pembayaran tidak diizinkan.'
    );

    $absolutePath = $storage->path($path);

    abort_unless(is_file($absolutePath), 404);

    return response()->file($absolutePath, [
        'Content-Type' => $mime,
        'Content-Disposition' => 'inline; filename="bukti-pembayaran.' . $allowedTypes[$mime] . '"',
        'X-Content-Type-Options' => 'nosniff',
        'Cache-Control' => 'private, no-store, max-age=0',
        'Pragma' => 'no-cache',
        'Content-Security-Policy' => "default-src 'none'; sandbox;",
    ]);
}
    /**
     * Menampilkan daftar pembayaran.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = Pembayaran::with([
            'tagihan.warga',
            'tagihan.iuran',
            'verifier'
        ])->latest();

        // Pencarian berdasarkan kode transaksi,
        // nomor tagihan, atau nama warga.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereLike('kode_transaksi', "%{$search}%", caseSensitive: false)
                    ->orWhereHas('tagihan', function ($tagihan) use ($search) {
                        $tagihan->whereLike('nomor_tagihan', "%{$search}%", caseSensitive: false)
                            ->orWhereHas('warga', function ($warga) use ($search) {
                                $warga->whereLike('nama', "%{$search}%", caseSensitive: false);
                            });
                    });
            });
        }

        // Filter status pembayaran.
        if (in_array($request->status, [
            'menunggu_verifikasi',
            'terverifikasi',
            'ditolak'
        ])) {
            $query->where('status', $request->status);
        }

        $pembayarans = $query->paginate(10)->withQueryString();

        // Ringkasan pembayaran (1 query agregat agar lebih ringan).
        $pembayaranStats = Pembayaran::query()
            ->selectRaw('COUNT(*) AS total_pembayaran')
            ->selectRaw("SUM(CASE WHEN status = 'menunggu_verifikasi' THEN 1 ELSE 0 END) AS menunggu_verifikasi")
            ->selectRaw("SUM(CASE WHEN status = 'terverifikasi' THEN 1 ELSE 0 END) AS terverifikasi")
            ->selectRaw("SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) AS ditolak")
            ->first();

        $totalPembayaran = (int) ($pembayaranStats->total_pembayaran ?? 0);
        $menungguVerifikasi = (int) ($pembayaranStats->menunggu_verifikasi ?? 0);
        $terverifikasi = (int) ($pembayaranStats->terverifikasi ?? 0);
        $ditolak = (int) ($pembayaranStats->ditolak ?? 0);

        $midtrans = app(MidtransService::class);
        $midtransIssue = $midtrans->isConfigured() ? $midtrans->configurationIssue() : null;

        return view('admin.pembayaran.index', compact(
            'pembayarans',
            'totalPembayaran',
            'menungguVerifikasi',
            'terverifikasi',
            'ditolak',
            'midtransIssue'
        ));
    }

    /**
     * Memverifikasi pembayaran warga.
     */
    public function verifikasi(Pembayaran $pembayaran)
    {
        $this->authorizeAdmin();

        $berhasil = DB::transaction(function () use ($pembayaran) {

            $data = Pembayaran::with('tagihan')
                ->lockForUpdate()
                ->findOrFail($pembayaran->id);

            // Pembayaran Midtrans diverifikasi otomatis melalui gateway, bukan verifikasi manual.
            if ($data->isMidtrans()) {
                return false;
            }

            // Mencegah pembayaran diproses lebih dari satu kali.
            if ($data->status !== 'menunggu_verifikasi') {
                return false;
            }

            // Pastikan tagihan terkait masih tersedia.
            if (!$data->tagihan) {
                return false;
            }

            $tagihan = Tagihan::whereKey($data->tagihan_id)
                ->lockForUpdate()
                ->first();

            if (!$tagihan || (int) $data->jumlah_bayar !== (int) $tagihan->nominal) {
                return false;
            }

            // Ubah status pembayaran.
            $data->update([
                'status' => 'terverifikasi',
                'diverifikasi_oleh' => Auth::id(),
                'diverifikasi_pada' => now(),
            ]);

            // Ubah status tagihan menjadi lunas.
            $tagihan->update([
                'status' => 'lunas',
            ]);

            return true;
        });

        if (!$berhasil) {
            return redirect()
                ->route('admin.pembayaran.index')
                ->with('error', 'Pembayaran tidak dapat diverifikasi. Periksa status pembayaran dan tagihannya.');
        }

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    /**
     * Menolak pembayaran warga.
     */
    public function tolak(Request $request, Pembayaran $pembayaran)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'catatan' => ['required', 'string', 'max:500'],
        ]);

        $berhasil = DB::transaction(function () use ($pembayaran, $validated) {

            $data = Pembayaran::whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->isMidtrans()) {
                return false;
            }

            // Hanya pembayaran yang menunggu verifikasi
            // yang boleh ditolak.
            if ($data->status !== 'menunggu_verifikasi') {
                return false;
            }

            $data->update([
                'status' => 'ditolak',
                'catatan' => $validated['catatan'],
                'diverifikasi_oleh' => Auth::id(),
                'diverifikasi_pada' => now(),
            ]);

            $tagihan = Tagihan::whereKey($data->tagihan_id)
                ->lockForUpdate()
                ->first();

            if ($tagihan) {
                $tagihan->update(['status' => 'ditolak']);
            }

            return true;
        });

        if (!$berhasil) {
            return redirect()
                ->route('admin.pembayaran.index')
                ->with('error', 'Pembayaran ini sudah pernah diproses.');
        }

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Pembayaran berhasil ditolak.');
    }

    /**
     * Menyinkronkan status transaksi Midtrans dari sisi Admin.
     */
    public function syncMidtrans(Pembayaran $pembayaran, MidtransService $midtrans): RedirectResponse
    {
        $this->authorizeAdmin();

        if (!$pembayaran->isMidtrans()) {
            return redirect()
                ->route('admin.pembayaran.index')
                ->with('error', 'Transaksi ini bukan pembayaran Midtrans.');
        }

        try {
            $statusPayload = $midtrans->fetchTransactionStatus($pembayaran->kode_transaksi);
            $updated = $midtrans->applyGatewayStatus($statusPayload, false);

            return redirect()
                ->route('admin.pembayaran.index')
                ->with('success', 'Status Midtrans berhasil disinkronkan: ' . str_replace('_', ' ', $updated->status) . '.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.pembayaran.index')
                ->with('error', $exception->getMessage());
        }
    }
}
