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

        $totalWargaAktif = Warga::where('status', 'aktif')->count();

        $wargaSudahBayar = Tagihan::whereYear('periode', $periodeSekarang->year)
            ->whereMonth('periode', $periodeSekarang->month)
            ->where('status', 'lunas')
            ->distinct('warga_id')
            ->count('warga_id');

        $wargaBelumBayar = Tagihan::whereYear('periode', $periodeSekarang->year)
            ->whereMonth('periode', $periodeSekarang->month)
            ->whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'ditolak'])
            ->distinct('warga_id')
            ->count('warga_id');

        $totalPendapatan = (int) DB::table('pembayarans')
            ->join('tagihans', 'pembayarans.tagihan_id', '=', 'tagihans.id')
            ->where('pembayarans.status', 'terverifikasi')
            ->whereYear('tagihans.periode', $periodeSekarang->year)
            ->whereMonth('tagihans.periode', $periodeSekarang->month)
            ->sum('pembayarans.jumlah_bayar');

        $targetTagihan = (int) Tagihan::whereYear('periode', $periodeSekarang->year)
            ->whereMonth('periode', $periodeSekarang->month)
            ->sum('nominal');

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

        $iuranTerdekat = Iuran::where('aktif', true)
            ->whereNotNull('tanggal_jatuh_tempo')
            ->whereDate('tanggal_jatuh_tempo', '>=', now()->toDateString())
            ->orderBy('tanggal_jatuh_tempo')
            ->first();

        if (!$iuranTerdekat) {
            $iuranTerdekat = Iuran::where('aktif', true)
                ->whereNotNull('tanggal_jatuh_tempo')
                ->orderByDesc('tanggal_jatuh_tempo')
                ->first();
        }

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
