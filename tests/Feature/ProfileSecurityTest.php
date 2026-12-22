<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_profile_requires_admin_role(): void
    {
        $wargaUser = User::factory()->create(['role' => 'warga']);

        $this->actingAs($wargaUser)
            ->get(route('admin.profil.index'))
            ->assertForbidden();

        $this->actingAs($wargaUser)
            ->get(route('warga.profil.index'))
            ->assertForbidden();
    }

    public function test_warga_can_update_profile_but_wrong_old_password_is_rejected(): void
    {
        $user = User::factory()->create([
            'role' => 'warga',
            'password' => 'PasswordBenar123',
        ]);

        $warga = Warga::create([
            'user_id' => $user->id,
            'kode_warga' => 'WG-SEC',
            'nama' => 'Warga Lama',
            'alamat' => 'Alamat Lama',
            'status' => 'aktif',
        ]);

        $this->actingAs($user)
            ->put(route('warga.profil.update'), [
                'name' => 'Warga Baru',
                'email' => 'warga.baru@example.test',
                'alamat' => 'Alamat Baru',
                'rt' => '01',
                'rw' => '02',
                'no_telepon' => '081234567890',
                'current_password' => 'PasswordSalah123',
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'PasswordBaru123',
            ])
            ->assertSessionHasErrors(['current_password']);

        $this->assertDatabaseHas('wargas', [
            'id' => $warga->id,
            'nama' => 'Warga Lama',
        ]);

        $this->actingAs($user)
            ->put(route('warga.profil.update'), [
                'name' => 'Warga Baru',
                'email' => 'warga.baru@example.test',
                'alamat' => 'Alamat Baru',
                'rt' => '01',
                'rw' => '02',
                'no_telepon' => '081234567890',
                'current_password' => 'PasswordBenar123',
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'PasswordBaru123',
            ])
            ->assertRedirect(route('warga.profil.index'));

        $user->refresh();
        $warga->refresh();

        $this->assertTrue(Hash::check('PasswordBaru123', $user->password));
        $this->assertSame('Warga Baru', $warga->nama);
    }

    public function test_admin_header_and_sidebar_profile_links_point_to_admin_profil(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('aria-label="Buka Profil Admin"', false)
            ->assertSee('href="' . route('admin.profil.index') . '"', false);

        $this->actingAs($admin)
            ->get(route('admin.profil.index'))
            ->assertOk()
            ->assertSee('Profil Admin | SIPAS', false);
    }
}
