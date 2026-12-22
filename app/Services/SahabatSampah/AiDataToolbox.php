<?php

namespace App\Services\SahabatSampah;

use App\Models\Iuran;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Warga;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

class AiDataToolbox
{
    public function __construct(private readonly User $user) {}

    public function execute(string $name, array $arguments = []): array
    {
        return match ($name) {
            'get_profile' => $this->getProfile(),
            'get_my_bills' => $this->getMyBills($arguments),
            'get_my_payments' => $this->getMyPayments($arguments),
            'get_active_fees' => $this->getActiveFees(),
            'get_admin_overview' => $this->getAdminOverview(),
            'get_admin_payment_summary' => $this->getAdminPaymentSummary($arguments),
            'get_admin_unpaid_bills' => $this->getAdminUnpaidBills($arguments),
            'get_admin_warga_summary' => $this->getAdminWargaSummary(),
            default => ['error' => 'Fungsi data tidak tersedia.'],
        };
    }

    private function ensureWarga(): ?Warga
    {
        if ($this->user->role !== 'warga') {
            return null;
        }

        return $this->user->warga;
    }

    private function getProfile(): array
    {
        if ($warga = $this->ensureWarga()) {
            return ['scope' => 'warga', 'profile' => [
                'nama' => $warga->nama,
                'kode_warga' => $warga->kode_warga,
                'alamat' => $warga->alamat,
                'rt' => $warga->rt,
                'rw' => $warga->rw,
                'status' => $warga->status,
            ]];
        }

        if ($this->user->role === 'admin') {
            return ['scope' => 'admin', 'profile' => [
                'nama' => $this->user->name,
                'email' => $this->user->email,
                'role' => 'admin',
            ]];
        }

        return ['error' => 'Akses profil tidak tersedia.'];
    }

    private function getMyBills(array $arguments): array
    {
        $warga = $this->ensureWarga();
        if (!$warga) {
            return ['error' => 'Fungsi tagihan hanya tersedia untuk akun warga.'];
        }

        $query = Tagihan::with('iuran')
            ->where('warga_id', $warga->id);

        if (!empty($arguments['periode'])) {
            $period = $this->parsePeriode((string) $arguments['periode']);
            if (!$period) {
                return ['error' => 'Format periode tidak dikenali. Gunakan format YYYY-MM, misalnya 2026-12.'];
            }

            $query->whereYear('periode', $period->year)
                ->whereMonth('periode', $period->month);
        }

        $tagihans = $query->orderByDesc('periode')->limit(12)->get();

        return [
            'scope' => 'warga_sendiri',
            'query_time' => now()->toIso8601String(),
            'tagihans' => $tagihans->map(fn(Tagihan $tagihan) => [
                'nomor_tagihan' => $tagihan->nomor_tagihan,
                'nama_iuran' => $tagihan->iuran?->nama_iuran,
                'periode' => $tagihan->periode?->translatedFormat('F Y'),
                'nominal' => (int) $tagihan->nominal,
                'tanggal_jatuh_tempo' => $tagihan->tanggal_jatuh_tempo?->toDateString(),
                'status' => $tagihan->status,
            ])->all(),
        ];
    }

    private function getMyPayments(array $arguments): array
    {
        $warga = $this->ensureWarga();
        if (!$warga) {
            return ['error' => 'Fungsi riwayat pembayaran hanya tersedia untuk akun warga.'];
        }

        $query = Pembayaran::with(['tagihan.iuran'])
            ->whereHas('tagihan', fn($q) => $q->where('warga_id', $warga->id));

        $limit = min(max((int) ($arguments['limit'] ?? 10), 1), 20);
        $payments = $query->latest('tanggal_bayar')->latest('id')->limit($limit)->get();

        return [
            'scope' => 'warga_sendiri',
            'pembayaran' => $payments->map(fn(Pembayaran $pembayaran) => [
                'kode_transaksi' => $pembayaran->kode_transaksi,
                'tanggal_bayar' => $pembayaran->tanggal_bayar?->toIso8601String(),
                'jumlah_bayar' => (int) $pembayaran->jumlah_bayar,
                'metode' => $pembayaran->metode,
                'status' => $pembayaran->status,
                'nama_iuran' => $pembayaran->tagihan?->iuran?->nama_iuran,
            ])->all(),
        ];
    }

    private function getActiveFees(): array
    {
        $fees = Iuran::where('aktif', true)
            ->orderBy('nama_iuran')
            ->get(['nama_iuran', 'nominal', 'deskripsi', 'tanggal_jatuh_tempo', 'cakupan']);

        return ['iuran_aktif' => $fees->map(fn(Iuran $iuran) => [
            'nama_iuran' => $iuran->nama_iuran,
            'nominal' => (int) $iuran->nominal,
            'deskripsi' => $iuran->deskripsi,
            'tanggal_jatuh_tempo' => $iuran->tanggal_jatuh_tempo?->toDateString(),
            'cakupan' => $iuran->cakupan,
        ])->all()];
    }

    private function getAdminOverview(): array
    {
        if ($this->user->role !== 'admin') {
            return ['error' => 'Informasi ringkasan admin tidak tersedia untuk akun warga.'];
        }

        $now = now()->startOfMonth();

        return [
            'periode' => $now->translatedFormat('F Y'),
            'warga_aktif' => Warga::where('status', 'aktif')->count(),
            'warga_sudah_bayar' => Tagihan::whereYear('periode', $now->year)->whereMonth('periode', $now->month)->where('status', 'lunas')->distinct('warga_id')->count('warga_id'),
            'warga_belum_bayar' => Tagihan::whereYear('periode', $now->year)->whereMonth('periode', $now->month)->whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'ditolak'])->distinct('warga_id')->count('warga_id'),
            'pendapatan_terverifikasi' => (int) DB::table('pembayarans')->join('tagihans', 'pembayarans.tagihan_id', '=', 'tagihans.id')->where('pembayarans.status', 'terverifikasi')->whereYear('tagihans.periode', $now->year)->whereMonth('tagihans.periode', $now->month)->sum('pembayarans.jumlah_bayar'),
        ];
    }

    private function getAdminPaymentSummary(array $arguments): array
    {
        if ($this->user->role !== 'admin') {
            return ['error' => 'Informasi pembayaran admin tidak tersedia untuk akun warga.'];
        }

        $limit = min(max((int) ($arguments['limit'] ?? 10), 1), 20);
        $payments = Pembayaran::with(['tagihan.warga', 'tagihan.iuran'])
            ->latest('tanggal_bayar')->latest('id')->limit($limit)->get();

        return ['pembayaran_terbaru' => $payments->map(fn(Pembayaran $payment) => [
            'kode_transaksi' => $payment->kode_transaksi,
            'nama_warga' => $payment->tagihan?->warga?->nama,
            'nama_iuran' => $payment->tagihan?->iuran?->nama_iuran,
            'jumlah_bayar' => (int) $payment->jumlah_bayar,
            'tanggal_bayar' => $payment->tanggal_bayar?->toIso8601String(),
            'status' => $payment->status,
        ])->all()];
    }

    private function getAdminUnpaidBills(array $arguments): array
    {
        if ($this->user->role !== 'admin') {
            return ['error' => 'Informasi daftar tagihan admin tidak tersedia untuk akun warga.'];
        }

        $limit = min(max((int) ($arguments['limit'] ?? 15), 1), 25);
        $tagihans = Tagihan::with(['warga', 'iuran'])
            ->whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'ditolak'])
            ->orderByDesc('periode')
            ->orderBy('id')
            ->limit($limit)
            ->get();

        return [
            'total_belum_lunas' => Tagihan::whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'ditolak'])->count(),
            'tagihan_belum_lunas' => $tagihans->map(fn(Tagihan $tagihan) => [
                'nomor_tagihan' => $tagihan->nomor_tagihan,
                'nama_warga' => $tagihan->warga?->nama,
                'kode_warga' => $tagihan->warga?->kode_warga,
                'nama_iuran' => $tagihan->iuran?->nama_iuran,
                'periode' => $tagihan->periode?->translatedFormat('F Y'),
                'nominal' => (int) $tagihan->nominal,
                'tanggal_jatuh_tempo' => $tagihan->tanggal_jatuh_tempo?->toDateString(),
                'status' => $tagihan->status,
            ])->all(),
        ];
    }

    private function getAdminWargaSummary(): array
    {
        if ($this->user->role !== 'admin') {
            return ['error' => 'Informasi daftar warga tidak tersedia untuk akun warga.'];
        }

        return [
            'total_warga' => Warga::count(),
            'warga_aktif' => Warga::where('status', 'aktif')->count(),
            'warga_nonaktif' => Warga::where('status', '!=', 'aktif')->count(),
        ];
    }

    private function parsePeriode(string $periode): ?Carbon
    {
        $normalized = strtolower(trim($periode));
        if ($normalized === '') {
            return null;
        }

        $indonesianMonths = [
            'januari' => 'january',
            'jan' => 'january',
            'februari' => 'february',
            'pebruari' => 'february',
            'feb' => 'february',
            'maret' => 'march',
            'mar' => 'march',
            'april' => 'april',
            'apr' => 'april',
            'mei' => 'may',
            'juni' => 'june',
            'jun' => 'june',
            'juli' => 'july',
            'jul' => 'july',
            'agustus' => 'august',
            'agu' => 'august',
            'ags' => 'august',
            'september' => 'september',
            'sep' => 'september',
            'oktober' => 'october',
            'okt' => 'october',
            'november' => 'november',
            'nopember' => 'november',
            'nov' => 'november',
            'desember' => 'december',
            'des' => 'december',
        ];

        $translated = preg_replace_callback(
            '/\b[a-z]+\b/',
            fn(array $match) => $indonesianMonths[$match[0]] ?? $match[0],
            $normalized
        );

        try {
            return Carbon::parse($translated)->startOfMonth();
        } catch (Throwable) {
            return null;
        }
    }
}
