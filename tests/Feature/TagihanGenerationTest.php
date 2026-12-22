<?php

namespace Tests\Feature;

use App\Models\Iuran;
use App\Models\Tagihan;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagihanGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_generate_tagihan_without_duplicate(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $wargaUser = User::factory()->create(['role' => 'warga']);

        $warga = Warga::create([
            'user_id' => $wargaUser->id,
            'kode_warga' => 'WG-001',
            'nama' => 'Warga Uji',
            'nik' => null,
            'alamat' => 'Alamat Uji',
            'rt' => '01',
            'rw' => '02',
            'no_telepon' => null,
            'status' => 'aktif',
        ]);

        $iuran = Iuran::create([
            'nama_iuran' => 'Iuran Sampah',
            'nominal' => 15000,
            'deskripsi' => null,
            'berlaku_mulai' => '2026-01-01',
            'berlaku_sampai' => null,
            'tanggal_jatuh_tempo' => '2026-12-10',
            'cakupan' => 'Bulanan',
            'aktif' => true,
        ]);

        $payload = [
            'periode' => '2026-12',
            'iuran_id' => $iuran->id,
            'tanggal_jatuh_tempo' => null,
        ];

        $this->actingAs($admin)
            ->post(route('admin.tagihan.generate'), $payload)
            ->assertRedirect();

        $this->assertDatabaseCount('tagihans', 1);

        $this->actingAs($admin)
            ->post(route('admin.tagihan.generate'), $payload)
            ->assertRedirect();

        $this->assertDatabaseCount('tagihans', 1);

        $this->assertDatabaseHas('tagihans', [
            'warga_id' => $warga->id,
            'iuran_id' => $iuran->id,
            'periode' => '2026-12-01 00:00:00',
            'status' => 'belum_bayar',
            'nominal' => 15000,
        ]);
    }
}
