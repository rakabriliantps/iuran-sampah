<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    private function wargaUser()
    {
        abort_unless(auth()->check() && auth()->user()->role === 'warga', 403);

        $user = auth()->user();
        abort_if(!$user->warga, 403, 'Data profil warga belum tersedia.');

        return $user;
    }

    public function index(): View
    {
        $user = $this->wargaUser();
        $warga = $user->warga;

        return view('warga.profil.index', compact('user', 'warga'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $this->wargaUser();
        $warga = $user->warga;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'alamat' => ['required', 'string', 'max:500'],
            'rt' => ['nullable', 'string', 'max:5'],
            'rw' => ['nullable', 'string', 'max:5'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (!empty($validated['password'])) {
            if (empty($validated['current_password']) || !Hash::check($validated['current_password'], $user->password)) {
                return back()->withInput()->withErrors([
                    'current_password' => 'Password lama tidak sesuai.',
                ]);
            }
        }

        DB::transaction(function () use ($user, $warga, $validated) {
            $warga->update([
                'nama' => $validated['name'],
                'alamat' => $validated['alamat'],
                'rt' => $validated['rt'] ?? null,
                'rw' => $validated['rw'] ?? null,
                'no_telepon' => $validated['no_telepon'] ?? null,
            ]);

            $user->name = $validated['name'];
            $user->email = $validated['email'];

            if (!empty($validated['password'])) {
                $user->password = $validated['password'];
            }

            $user->save();
        });

        return redirect()
            ->route('warga.profil.index')
            ->with('success', 'Profil warga berhasil diperbarui.');
    }
}
