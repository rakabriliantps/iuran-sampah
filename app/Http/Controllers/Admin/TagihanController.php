<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Iuran;
use App\Models\Tagihan;
use App\Models\Warga;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TagihanController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin();

        $query = Tagihan::with(['warga', 'iuran'])
            ->orderByDesc('periode')
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->whereLike('nomor_tagihan', "%{$search}%", caseSensitive: false)
                    ->orWhereHas('warga', function ($warga) use ($search) {
                        $warga->whereLike('nama', "%{$search}%", caseSensitive: false)
                            ->orWhereLike('kode_warga', "%{$search}%", caseSensitive: false);
                    });
            });
        }

        if ($request->filled('status') && in_array($request->status, ['belum_bayar', 'menunggu_verifikasi', 'lunas', 'ditolak'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('warga_id')) {
            $query->where('warga_id', $request->warga_id);
        }

        if ($request->filled('periode')) {
            try {
                $periode = Carbon::createFromFormat('Y-m', $request->periode)->startOfMonth();
                $query->whereYear('periode', $periode->year)->whereMonth('periode', $periode->month);
            } catch (\Throwable $exception) {
                // Format periode divalidasi pada form; nilai tidak valid diabaikan pada filter GET.
            }
        }

        $tagihans = $query->paginate(10)->withQueryString();

        $wargas = Warga::where('status', 'aktif')->orderBy('nama')->get();
        $iurans = Iuran::where('aktif', true)->orderBy('nama_iuran')->get();

        $ringkasanStats = Tagihan::query()
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw("SUM(CASE WHEN status = 'lunas' THEN 1 ELSE 0 END) AS lunas")
            ->selectRaw("SUM(CASE WHEN status IN ('belum_bayar', 'menunggu_verifikasi', 'ditolak') THEN 1 ELSE 0 END) AS belum_bayar")
            ->first();

        $ringkasan = [
            'total' => (int) ($ringkasanStats->total ?? 0),
            'lunas' => (int) ($ringkasanStats->lunas ?? 0),
            'belum_bayar' => (int) ($ringkasanStats->belum_bayar ?? 0),
        ];

        return view('admin.tagihan.index', compact(
            'tagihans',
            'wargas',
            'iurans',
            'ringkasan'
        ));
    }

    public function generate(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'periode' => ['required', 'date_format:Y-m'],
            'iuran_id' => ['nullable', 'integer', 'exists:iurans,id'],
            'tanggal_jatuh_tempo' => ['nullable', 'date'],
        ]);

        $periode = Carbon::createFromFormat('Y-m', $validated['periode'])->startOfMonth();

        $iuranQuery = Iuran::where('aktif', true);

        if (!empty($validated['iuran_id'])) {
            $iuranQuery->whereKey($validated['iuran_id']);
        }

        $iurans = $iuranQuery->get()->filter(function (Iuran $iuran) use ($periode) {
            if ($iuran->berlaku_mulai && $periode->lt($iuran->berlaku_mulai->startOfMonth())) {
                return false;
            }

            if ($iuran->berlaku_sampai && $periode->gt($iuran->berlaku_sampai->startOfMonth())) {
                return false;
            }

            return true;
        });

        $wargas = Warga::where('status', 'aktif')->get();
        $dibuat = 0;
        $dilewati = 0;

        DB::transaction(function () use ($iurans, $wargas, $periode, $validated, &$dibuat, &$dilewati) {
            foreach ($iurans as $iuran) {
                foreach ($wargas as $warga) {
                    $existing = Tagihan::where('warga_id', $warga->id)
                        ->where('iuran_id', $iuran->id)
                        ->whereYear('periode', $periode->year)
                        ->whereMonth('periode', $periode->month)
                        ->exists();

                    if ($existing) {
                        $dilewati++;
                        continue;
                    }

                    $jatuhTempo = $periode->copy()->endOfMonth();

                    if (!empty($validated['tanggal_jatuh_tempo'])) {
                        $jatuhTempo = Carbon::parse($validated['tanggal_jatuh_tempo']);
                    } elseif ($iuran->tanggal_jatuh_tempo) {
                        $hariTerakhir = $periode->copy()->endOfMonth()->day;
                        $hariJatuhTempo = min((int) $iuran->tanggal_jatuh_tempo->day, $hariTerakhir);
                        $jatuhTempo = $periode->copy()->day($hariJatuhTempo);
                    }

                    Tagihan::create([
                        'nomor_tagihan' => 'TG-' . $periode->format('Ym') . '-W' . str_pad((string) $warga->id, 4, '0', STR_PAD_LEFT) . '-I' . str_pad((string) $iuran->id, 3, '0', STR_PAD_LEFT),
                        'warga_id' => $warga->id,
                        'iuran_id' => $iuran->id,
                        'periode' => $periode->toDateString(),
                        'nominal' => $iuran->nominal,
                        'tanggal_jatuh_tempo' => $jatuhTempo->toDateString(),
                        'status' => 'belum_bayar',
                        'catatan' => $iuran->cakupan,
                    ]);

                    $dibuat++;
                }
            }
        });

        return redirect()
            ->route('admin.tagihan.index', ['periode' => $periode->format('Y-m')])
            ->with('success', "Tagihan berhasil diproses: {$dibuat} dibuat, {$dilewati} dilewati karena sudah ada.");
    }

    public function updateJatuhTempo(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'tanggal_jatuh_tempo' => ['required', 'date'],
        ]);

        $tagihan->update([
            'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
        ]);

        return back()->with('success', 'Tanggal jatuh tempo tagihan berhasil diperbarui.');
    }
}
