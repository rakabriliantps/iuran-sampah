<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class WargaController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );
    }

    // Menampilkan daftar warga
    public function index(Request $request): View
    {
        $this->authorizeAdmin();

        $query = Warga::with('user')->orderBy('nama');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->whereLike('nama', "%{$search}%", caseSensitive: false)
                    ->orWhereLike('kode_warga', "%{$search}%", caseSensitive: false)
                    ->orWhereLike('nik', "%{$search}%", caseSensitive: false);
            });
        }

        if ($request->filled('status') && in_array($request->status, ['aktif', 'nonaktif'], true)) {
            $query->where('status', $request->status);
        }

        $wargas = $query->paginate(10)->withQueryString();

        return view('admin.warga.index', compact('wargas'));
    }

    // Menampilkan form tambah warga
    public function create(): View
    {
        $this->authorizeAdmin();

        return view('admin.warga.create');
    }

    // Menyimpan warga baru dan akun login
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'kode_warga' => [
                'required',
                'string',
                'max:30',
                'unique:wargas,kode_warga'
            ],
            'nama' => [
                'required',
                'string',
                'min:2',
                'max:150',
                'regex:/^[\pL\pM .\'-]+$/u',
                'not_regex:/^\d+$/',
            ],
            'nik' => [
                'required',
                'string',
                'size:16',
                'regex:/^\d{16}$/',
                'unique:wargas,nik',
            ],
            'alamat' => ['required', 'string', 'min:5', 'max:500'],
            'rt' => ['nullable', 'string', 'regex:/^\d{1,5}$/'],
            'rw' => ['nullable', 'string', 'regex:/^\d{1,5}$/'],
            'no_telepon' => [
                'required',
                'string',
                'regex:/^08\d{8,11}$/',
            ],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'warga',
            ]);

            Warga::create([
                'user_id' => $user->id,
                'kode_warga' => $validated['kode_warga'],
                'nama' => $validated['nama'],
                'nik' => $validated['nik'] ?? null,
                'alamat' => $validated['alamat'],
                'rt' => $validated['rt'] ?? null,
                'rw' => $validated['rw'] ?? null,
                'no_telepon' => $validated['no_telepon'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('admin.warga.index')
            ->with('success', 'Data warga berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(Warga $warga): View
    {
        $this->authorizeAdmin();

        $warga->load('user');

        return view('admin.warga.edit', compact('warga'));
    }

    // Memperbarui data warga
    public function update(Request $request, Warga $warga): RedirectResponse
    {
        $this->authorizeAdmin();

        $passwordRules = $warga->user_id
            ? ['nullable', 'string', 'min:8', 'confirmed']
            : ['required', 'string', 'min:8', 'confirmed'];

        $validated = $request->validate([
            'kode_warga' => [
                'required',
                'string',
                'max:30',
                Rule::unique('wargas', 'kode_warga')->ignore($warga->id)
            ],
            'nama' => [
                'required',
                'string',
                'min:2',
                'max:150',
                'regex:/^[\pL\pM .\'-]+$/u',
                'not_regex:/^\d+$/',
            ],
            'nik' => [
                'required',
                'string',
                'size:16',
                'regex:/^\d{16}$/',
                Rule::unique('wargas', 'nik')->ignore($warga->id)
            ],
            'alamat' => ['required', 'string', 'min:5', 'max:500'],
            'rt' => ['nullable', 'string', 'regex:/^\d{1,5}$/'],
            'rw' => ['nullable', 'string', 'regex:/^\d{1,5}$/'],
            'no_telepon' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail) use ($warga) {
                    if (
                        (string) $value !== (string) $warga->no_telepon
                        && !preg_match('/^08\d{8,11}$/', (string) $value)
                    ) {
                        $fail('Nomor HP/WhatsApp harus diawali 08 dan terdiri dari 10–13 digit angka.');
                    }
                },
            ],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($warga->user_id)
            ],
            'password' => $passwordRules,
        ]);

        DB::transaction(function () use ($validated, $warga) {

            $warga->update([
                'kode_warga' => $validated['kode_warga'],
                'nama' => $validated['nama'],
                'nik' => $validated['nik'] ?? null,
                'alamat' => $validated['alamat'],
                'rt' => $validated['rt'] ?? null,
                'rw' => $validated['rw'] ?? null,
                'no_telepon' => $validated['no_telepon'] ?? null,
                'status' => $validated['status'],
            ]);

            $user = $warga->user;

            if ($user) {
                $user->name = $validated['nama'];
                $user->email = $validated['email'];

                if (!empty($validated['password'])) {
                    $user->password = $validated['password'];
                }

                $user->save();
            } else {
                $user = User::create([
                    'name' => $validated['nama'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'role' => 'warga',
                ]);

                $warga->user()->associate($user);
                $warga->save();
            }
        });

        return redirect()
            ->route('admin.warga.index')
            ->with('success', 'Data warga berhasil diperbarui.');
    }

    // Menghapus warga yang belum mempunyai tagihan
    public function destroy(Warga $warga): RedirectResponse
    {
        $this->authorizeAdmin();

        $hasBills = DB::table('tagihans')
            ->where('warga_id', $warga->id)
            ->exists();

        if ($hasBills) {
            return back()->with(
                'error',
                'Warga memiliki riwayat tagihan. Ubah status menjadi nonaktif agar riwayat pembayaran tetap tersimpan.'
            );
        }

        DB::transaction(function () use ($warga) {
            $user = $warga->user;

            $warga->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.warga.index')
            ->with('success', 'Data warga berhasil dihapus.');
    }
}
