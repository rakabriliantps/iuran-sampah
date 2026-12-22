<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Iuran;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class IuranController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );
    }

    // MENAMPILKAN DATA IURAN
    public function index(Request $request): View
    {
        $this->authorizeAdmin();

        $query = Iuran::query()
            ->orderByDesc('berlaku_mulai')
            ->orderByDesc('id');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->whereLike('nama_iuran', "%{$search}%", caseSensitive: false)
                    ->orWhereLike('cakupan', "%{$search}%", caseSensitive: false);
            });
        }

        if ($request->status === 'aktif') {
            $query->where('aktif', true);
        } elseif ($request->status === 'nonaktif') {
            $query->where('aktif', false);
        }

        $iurans = $query->paginate(10)->withQueryString();

        $totalIuran = Iuran::count();
        $aktifIuran = Iuran::where('aktif', true)->count();
        $nonaktifIuran = Iuran::where('aktif', false)->count();

        return view('admin.iuran.index', compact(
            'iurans',
            'totalIuran',
            'aktifIuran',
            'nonaktifIuran'
        ));
    }

    // FORM TAMBAH IURAN
    public function create(): View
    {
        $this->authorizeAdmin();

        return view('admin.iuran.create');
    }

    // MENYIMPAN IURAN
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'nama_iuran' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'not_regex:/^\d+$/',
            ],
            'nominal' => ['required', 'integer', 'min:1', 'max:100000000'],
            'deskripsi' => ['nullable', 'string'],
            'berlaku_mulai' => ['nullable', 'date'],
            'berlaku_sampai' => [
                'nullable',
                'date',
                'after_or_equal:berlaku_mulai'
            ],
            'tanggal_jatuh_tempo' => ['nullable', 'date'],
            'cakupan' => ['nullable', 'string', 'max:180'],
            'aktif' => ['required', 'boolean'],
        ]);

        Iuran::create($validated);

        return redirect()
            ->route('admin.iuran.index')
            ->with('success', 'Data iuran berhasil ditambahkan.');
    }

    // FORM EDIT IURAN
    public function edit(Iuran $iuran): View
    {
        $this->authorizeAdmin();

        return view('admin.iuran.edit', compact('iuran'));
    }

    // MEMPERBARUI IURAN
    public function update(Request $request, Iuran $iuran): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'nama_iuran' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'not_regex:/^\d+$/',
            ],
            'nominal' => ['required', 'integer', 'min:1', 'max:100000000'],
            'deskripsi' => ['nullable', 'string'],
            'berlaku_mulai' => ['nullable', 'date'],
            'berlaku_sampai' => [
                'nullable',
                'date',
                'after_or_equal:berlaku_mulai'
            ],
            'tanggal_jatuh_tempo' => ['nullable', 'date'],
            'cakupan' => ['nullable', 'string', 'max:180'],
            'aktif' => ['required', 'boolean'],
        ]);

        $iuran->update($validated);

        return redirect()
            ->route('admin.iuran.index')
            ->with('success', 'Data iuran berhasil diperbarui.');
    }

    // MENGHAPUS IURAN
    public function destroy(Iuran $iuran): RedirectResponse
    {
        $this->authorizeAdmin();

        $hasBills = DB::table('tagihans')
            ->where('iuran_id', $iuran->id)
            ->exists();

        if ($hasBills) {
            return back()->with(
                'error',
                'Iuran sudah digunakan dalam tagihan. Nonaktifkan iuran agar riwayat tetap tersimpan.'
            );
        }

        $iuran->delete();

        return redirect()
            ->route('admin.iuran.index')
            ->with('success', 'Data iuran berhasil dihapus.');
    }
}
