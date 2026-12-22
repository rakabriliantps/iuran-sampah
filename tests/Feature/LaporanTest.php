<?php

namespace Tests\Feature;

use App\Models\Iuran;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_and_export_verified_payments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $wargaUser = User::factory()->create(['role' => 'warga']);

        $warga = Warga::create([
            'user_id' => $wargaUser->id,
            'kode_warga' => 'WG-LAP',
            'nama' => 'Warga Laporan',
            'alamat' => 'Alamat Uji',
            'status' => 'aktif',
        ]);

        $iuran = Iuran::create([
            'nama_iuran' => 'Iuran Sampah',
            'nominal' => 15000,
            'aktif' => true,
        ]);

        $tagihan = Tagihan::create([
            'nomor_tagihan' => 'TG-LAP',
            'warga_id' => $warga->id,
            'iuran_id' => $iuran->id,
            'periode' => '2026-12-01',
            'nominal' => 15000,
            'status' => 'lunas',
        ]);

        Pembayaran::create([
            'kode_transaksi' => 'TRX-LAP',
            'tagihan_id' => $tagihan->id,
            'tanggal_bayar' => '2026-12-01 10:00:00',
            'jumlah_bayar' => 15000,
            'metode' => 'transfer',
            'status' => 'terverifikasi',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.laporan.index', ['bulan' => '2026-12']))
            ->assertOk()
            ->assertSeeText('Rp 15.000');

        $response = $this->actingAs($admin)
            ->get(route('admin.laporan.export', ['bulan' => '2026-12']));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $response->assertHeader('content-disposition');
    }
}
