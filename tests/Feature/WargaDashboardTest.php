<?php

namespace Tests\Feature;

use App\Models\Iuran;
use App\Models\Tagihan;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WargaDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_only_sees_own_tagihan_on_dashboard(): void
    {
        $wargaUser = User::factory()->create(['role' => 'warga']);
        $otherUser = User::factory()->create(['role' => 'warga']);

        $warga = Warga::create([
            'user_id' => $wargaUser->id,
            'kode_warga' => 'WG-OWN',
            'nama' => 'Warga Pemilik',
            'nik' => null,
            'alamat' => 'Alamat Pemilik',
            'rt' => '01',
            'rw' => '02',
            'no_telepon' => null,
            'status' => 'aktif',
        ]);

        $other = Warga::create([
            'user_id' => $otherUser->id,
            'kode_warga' => 'WG-OTHER',
            'nama' => 'Warga Lain',
            'nik' => null,
            'alamat' => 'Alamat Lain',
            'rt' => '03',
            'rw' => '04',
            'no_telepon' => null,
            'status' => 'aktif',
        ]);

        $iuran = Iuran::create([
            'nama_iuran' => 'Iuran Sampah',
            'nominal' => 15000,
            'berlaku_mulai' => '2026-01-01',
            'berlaku_sampai' => null,
            'tanggal_jatuh_tempo' => '2026-12-10',
            'cakupan' => 'Bulanan',
            'aktif' => true,
        ]);

        Tagihan::create([
            'nomor_tagihan' => 'TG-OWN',
            'warga_id' => $warga->id,
            'iuran_id' => $iuran->id,
            'periode' => '2026-12-01',
            'nominal' => 15000,
            'tanggal_jatuh_tempo' => '2026-12-10',
            'status' => 'belum_bayar',
        ]);

        Tagihan::create([
            'nomor_tagihan' => 'TG-OTHER',
            'warga_id' => $other->id,
            'iuran_id' => $iuran->id,
            'periode' => '2026-12-01',
            'nominal' => 15000,
            'tanggal_jatuh_tempo' => '2026-12-10',
            'status' => 'belum_bayar',
        ]);

        $response = $this->actingAs($wargaUser)
            ->get(route('warga.dashboard'));

        $response->assertOk();
        $response->assertSeeText('Warga Pemilik');
        $response->assertDontSeeText('Warga Lain');
        $response->assertDontSeeText('Alamat Lain');
        $response->assertSeeText('Iuran Sampah');
    }

    public function test_admin_cannot_open_warga_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('warga.dashboard'))
            ->assertForbidden();
    }
}
