<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Iuran;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Warga;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);

        $periodeSekarang = now()->startOfMonth();
        $periodeAwal = $periodeSekarang->toDateString();
        $periodeAkhir = $periodeSekarang->copy()->endOfMonth()->toDateString();

        $totalWargaAktif = Warga::where('status', 'aktif')->count();

        $tagihanStats = Tagihan::whereBetween('periode', [$periodeAwal, $periodeAkhir])
            ->selectRaw("COUNT(DISTINCT CASE WHEN status = 'lunas' THEN warga_id END) AS warga_sudah_bayar")
            ->selectRaw("COUNT(DISTINCT CASE WHEN status IN ('belum_bayar', 'menunggu_verifikasi', 'ditolak') THEN warga_id END) AS warga_belum_bayar")
            ->selectRaw('COALESCE(SUM(nominal), 0) AS target_tagihan')
            ->first();

        $wargaSudahBayar = (int) ($tagihanStats->warga_sudah_bayar ?? 0);
        $wargaBelumBayar = (int) ($tagihanStats->warga_belum_bayar ?? 0);
        $targetTagihan = (int) ($tagihanStats->target_tagihan ?? 0);

        $totalPendapatan = (int) DB::table('pembayarans')
            ->join('tagihans', 'pembayarans.tagihan_id', '=', 'tagihans.id')
            ->where('pembayarans.status', 'terverifikasi')
            ->whereBetween('tagihans.periode', [$periodeAwal, $periodeAkhir])
            ->sum('pembayarans.jumlah_bayar');

        $persentaseLunas = $totalWargaAktif > 0
            ? round(($wargaSudahBayar / $totalWargaAktif) * 100, 1)
            : 0;

        $pembayaranTerbaru = Pembayaran::with([
            'tagihan.warga',
            'tagihan.iuran',
        ])
            ->latest('tanggal_bayar')
            ->latest('id')
            ->take(5)
            ->get();

        $today = now()->toDateString();
        $iuranTerdekat = Iuran::where('aktif', true)
            ->whereNotNull('tanggal_jatuh_tempo')
            ->orderByRaw('CASE WHEN tanggal_jatuh_tempo >= ? THEN 0 ELSE 1 END', [$today])
            ->orderByRaw('CASE WHEN tanggal_jatuh_tempo >= ? THEN tanggal_jatuh_tempo END ASC', [$today])
            ->orderByDesc('tanggal_jatuh_tempo')
            ->first();

        $sisaHariJatuhTempo = null;
        if ($iuranTerdekat?->tanggal_jatuh_tempo) {
            $jatuhTempo = Carbon::parse($iuranTerdekat->tanggal_jatuh_tempo)->startOfDay();
            $sisaHariJatuhTempo = (int) now()->startOfDay()->diffInDays($jatuhTempo, false);
        }

        $periodeLabel = $periodeSekarang->locale('id')->translatedFormat('F Y');

        return view('dashboard', compact(
            'totalWargaAktif',
            'wargaSudahBayar',
            'wargaBelumBayar',
            'persentaseLunas',
            'totalPendapatan',
            'targetTagihan',
            'pembayaranTerbaru',
            'periodeLabel',
            'iuranTerdekat',
            'sisaHariJatuhTempo'
        ));
    }
}
