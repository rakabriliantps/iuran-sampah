<?php

namespace Tests\Feature;

use App\Models\Iuran;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WargaIuranValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_store_requires_valid_nik_phone_name_and_address(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.warga.store'), [
                'kode_warga' => 'WG-VAL-001',
                'nama' => '12345',
                'nik' => '12345ABC!67890123',
                'alamat' => 'Alamat Uji',
                'rt' => '01',
                'rw' => '02',
                'no_telepon' => '628123456789',
                'status' => 'aktif',
                'email' => 'validasi@example.test',
                'password' => 'Password123',
                'password_confirmation' => 'Password123',
            ])
            ->assertSessionHasErrors(['nama', 'nik', 'no_telepon']);

        $this->assertDatabaseCount('wargas', 0);
    }

    public function test_nik_must_be_unique_and_numeric(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'warga']);

        Warga::create([
            'user_id' => $user->id,
            'kode_warga' => 'WG-EXIST',
            'nama' => 'Warga Lama',
            'nik' => '1234567890123456',
            'alamat' => 'Alamat Lama',
            'rt' => '01',
            'rw' => '02',
            'no_telepon' => '081234567890',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.warga.store'), [
                'kode_warga' => 'WG-VAL-002',
                'nama' => 'Warga Valid',
                'nik' => '1234567890123456',
                'alamat' => 'Alamat Valid',
                'rt' => '01',
                'rw' => '02',
                'no_telepon' => '081234567890',
                'status' => 'aktif',
                'email' => 'warga.valid@example.test',
                'password' => 'Password123',
                'password_confirmation' => 'Password123',
            ])
            ->assertSessionHasErrors(['nik']);
    }

    public function test_iuran_nominal_must_be_positive(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.iuran.store'), [
                'nama_iuran' => 'Iuran Validasi',
                'nominal' => 0,
                'deskripsi' => null,
                'berlaku_mulai' => '2026-12-01',
                'berlaku_sampai' => '2026-11-01',
                'tanggal_jatuh_tempo' => '2026-12-10',
                'cakupan' => 'RT 01',
                'aktif' => 1,
            ])
            ->assertSessionHasErrors(['nominal', 'berlaku_sampai']);

        $this->assertDatabaseCount('iurans', 0);
    }
}
