<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->check() && auth()->user()->role === 'warga', 403);

        $warga = auth()->user()->warga;

        abort_if(!$warga, 403, 'Data profil warga belum tersedia.');

        $tagihans = Tagihan::with(['iuran', 'pembayarans'])
            ->where('warga_id', $warga->id)
            ->orderByDesc('periode')
            ->orderByDesc('id')
            ->get();

        $tagihanAktif = $tagihans
            ->where('status', '!=', 'lunas')
            ->count();

        $totalKewajiban = (int) $tagihans
            ->where('status', '!=', 'lunas')
            ->sum('nominal');

        $jatuhTempoTerdekat = $tagihans
            ->where('status', '!=', 'lunas')
            ->filter(fn(Tagihan $tagihan) => $tagihan->tanggal_jatuh_tempo !== null)
            ->sortBy(fn(Tagihan $tagihan) => $tagihan->tanggal_jatuh_tempo)
            ->first();

        $riwayatPembayaran = Pembayaran::with(['tagihan.iuran'])
            ->whereHas('tagihan', function ($query) use ($warga) {
                $query->where('warga_id', $warga->id);
            })
            ->latest('tanggal_bayar')
            ->latest('id')
            ->take(10)
            ->get();

        $ringkasanStatus = [
            'lunas' => $tagihans->where('status', 'lunas')->count(),
            'belum_bayar' => $tagihans->where('status', 'belum_bayar')->count(),
            'menunggu_verifikasi' => $tagihans->where('status', 'menunggu_verifikasi')->count(),
            'ditolak' => $tagihans->where('status', 'ditolak')->count(),
        ];

        return view('warga.dashboard', compact(
            'warga',
            'tagihans',
            'tagihanAktif',
            'totalKewajiban',
            'jatuhTempoTerdekat',
            'riwayatPembayaran',
            'ringkasanStatus'
        ));
    }
}
