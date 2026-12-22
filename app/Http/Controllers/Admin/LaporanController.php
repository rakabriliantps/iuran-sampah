<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;

class LaporanController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai'
            ],
            'bulan' => ['nullable', 'date_format:Y-m'],
            'tahun' => ['nullable', 'digits:4'],
        ]);

        $mulai = $validated['tanggal_mulai'] ?? null;
        $selesai = $validated['tanggal_selesai'] ?? null;

        if (!empty($validated['bulan'])) {
            $bulan = Carbon::createFromFormat('Y-m', $validated['bulan'])->startOfMonth();
            $mulai = $bulan->toDateString();
            $selesai = $bulan->copy()->endOfMonth()->toDateString();
        } elseif (!empty($validated['tahun'])) {
            $mulai = Carbon::createFromDate((int) $validated['tahun'], 1, 1)->toDateString();
            $selesai = Carbon::createFromDate((int) $validated['tahun'], 12, 31)->toDateString();
        }

        // Pembayaran yang sudah terverifikasi.
        $pembayaranQuery = Pembayaran::with([
            'tagihan.warga',
            'tagihan.iuran'
        ])->where('status', 'terverifikasi');

        if ($mulai) {
            $pembayaranQuery->whereDate('tanggal_bayar', '>=', $mulai);
        }

        if ($selesai) {
            $pembayaranQuery->whereDate('tanggal_bayar', '<=', $selesai);
        }

        // Ringkasan pemasukan.
        $totalPemasukan = (clone $pembayaranQuery)
            ->sum('jumlah_bayar');

        $jumlahTransaksi = (clone $pembayaranQuery)
            ->count();

        // Pengelompokan metode pembayaran.
        $metodePembayaran = (clone $pembayaranQuery)
            ->select(
                'metode',
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(jumlah_bayar) as total_pemasukan')
            )
            ->groupBy('metode')
            ->get();

        // Tagihan yang statusnya belum lunas.
        $tagihanQuery = Tagihan::with([
            'warga',
            'iuran'
        ])->where('status', '!=', 'lunas');

        if ($mulai) {
            $tagihanQuery->whereDate('periode', '>=', $mulai);
        }

        if ($selesai) {
            $tagihanQuery->whereDate('periode', '<=', $selesai);
        }

        $totalTunggakan = (clone $tagihanQuery)
            ->sum('nominal');

        $jumlahTunggakan = (clone $tagihanQuery)
            ->count();

        // Daftar transaksi pembayaran.
        $riwayatPembayaran = (clone $pembayaranQuery)
            ->latest('tanggal_bayar')
            ->paginate(10, ['*'], 'halaman_pembayaran')
            ->withQueryString();

        // Daftar tagihan belum lunas.
        $tagihanMenunggak = (clone $tagihanQuery)
            ->latest('periode')
            ->paginate(10, ['*'], 'halaman_tunggakan')
            ->withQueryString();

        return view('admin.laporan.index', compact(
            'mulai',
            'selesai',
            'totalPemasukan',
            'jumlahTransaksi',
            'metodePembayaran',
            'totalTunggakan',
            'jumlahTunggakan',
            'riwayatPembayaran',
            'tagihanMenunggak'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'bulan' => ['nullable', 'date_format:Y-m'],
            'tahun' => ['nullable', 'digits:4'],
        ]);

        $mulai = $validated['tanggal_mulai'] ?? null;
        $selesai = $validated['tanggal_selesai'] ?? null;

        if (!empty($validated['bulan'])) {
            $bulan = Carbon::createFromFormat('Y-m', $validated['bulan'])->startOfMonth();
            $mulai = $bulan->toDateString();
            $selesai = $bulan->copy()->endOfMonth()->toDateString();
        } elseif (!empty($validated['tahun'])) {
            $mulai = Carbon::createFromDate((int) $validated['tahun'], 1, 1)->toDateString();
            $selesai = Carbon::createFromDate((int) $validated['tahun'], 12, 31)->toDateString();
        }

        $query = Pembayaran::with(['tagihan.warga', 'tagihan.iuran'])
            ->where('status', 'terverifikasi');

        if ($mulai) {
            $query->whereDate('tanggal_bayar', '>=', $mulai);
        }

        if ($selesai) {
            $query->whereDate('tanggal_bayar', '<=', $selesai);
        }

        $filename = 'laporan-pembayaran-' . now()->format('Ymd-His') . '.csv';

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kode Transaksi', 'Tanggal Bayar', 'Nama Warga', 'Kode Warga', 'Jenis Iuran', 'Periode', 'Metode', 'Jumlah Bayar']);

            $query->latest('tanggal_bayar')->chunk(200, function ($rows) use ($handle) {
                foreach ($rows as $pembayaran) {
                    fputcsv($handle, [
                        $pembayaran->kode_transaksi,
                        $pembayaran->tanggal_bayar?->format('Y-m-d'),
                        $pembayaran->tagihan?->warga?->nama,
                        $pembayaran->tagihan?->warga?->kode_warga,
                        $pembayaran->tagihan?->iuran?->nama_iuran,
                        $pembayaran->tagihan?->periode?->format('Y-m'),
                        $pembayaran->metode,
                        $pembayaran->jumlah_bayar,
                    ]);
                }
            });

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
