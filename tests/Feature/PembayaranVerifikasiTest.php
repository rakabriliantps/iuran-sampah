<?php

namespace Tests\Feature;

use App\Models\Iuran;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranVerifikasiTest extends TestCase
{
    use RefreshDatabase;

    private function makePayment(int $jumlah = 15000): array
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $wargaUser = User::factory()->create(['role' => 'warga']);
        $warga = Warga::create([
            'user_id' => $wargaUser->id,
            'kode_warga' => 'WG-VER',
            'nama' => 'Warga Verifikasi',
            'alamat' => 'Alamat Uji',
            'status' => 'aktif',
        ]);
        $iuran = Iuran::create([
            'nama_iuran' => 'Iuran Sampah',
            'nominal' => 15000,
            'aktif' => true,
        ]);
        $tagihan = Tagihan::create([
            'nomor_tagihan' => 'TG-VER',
            'warga_id' => $warga->id,
            'iuran_id' => $iuran->id,
            'periode' => '2026-12-01',
            'nominal' => 15000,
            'status' => 'menunggu_verifikasi',
        ]);
        $pembayaran = Pembayaran::create([
            'kode_transaksi' => 'TRX-VER',
            'tagihan_id' => $tagihan->id,
            'tanggal_bayar' => now(),
            'jumlah_bayar' => $jumlah,
            'metode' => 'tunai',
            'status' => 'menunggu_verifikasi',
        ]);

        return [$admin, $tagihan, $pembayaran];
    }

    public function test_admin_can_verify_once_and_tagihan_becomes_lunas(): void
    {
        [$admin, $tagihan, $pembayaran] = $this->makePayment();

        $this->actingAs($admin)
            ->post(route('admin.pembayaran.verifikasi', $pembayaran))
            ->assertRedirect(route('admin.pembayaran.index'));

        $this->assertDatabaseHas('pembayarans', ['id' => $pembayaran->id, 'status' => 'terverifikasi']);
        $this->assertDatabaseHas('tagihans', ['id' => $tagihan->id, 'status' => 'lunas']);

        $this->actingAs($admin)
            ->post(route('admin.pembayaran.verifikasi', $pembayaran))
            ->assertSessionHas('error');
    }

    public function test_admin_rejection_requires_note_and_changes_tagihan_status(): void
    {
        [$admin, $tagihan, $pembayaran] = $this->makePayment();

        $this->actingAs($admin)
            ->post(route('admin.pembayaran.tolak', $pembayaran), ['catatan' => 'Bukti pembayaran tidak terbaca'])
            ->assertRedirect(route('admin.pembayaran.index'));

        $this->assertDatabaseHas('pembayarans', ['id' => $pembayaran->id, 'status' => 'ditolak']);
        $this->assertDatabaseHas('tagihans', ['id' => $tagihan->id, 'status' => 'ditolak']);
    }

    public function test_admin_can_view_pembayaran_index_and_private_proof_file(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        [$admin, $tagihan, $pembayaran] = $this->makePayment();
        $path = UploadedFile::fake()->image('bukti.png', 120, 120)->store('pembayaran', 'local');
        $pembayaran->update(['bukti_pembayaran' => $path, 'metode' => 'qris']);

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertSee(route('admin.pembayaran.bukti', $pembayaran), false);

        $response = $this->actingAs($admin)
            ->get(route('admin.pembayaran.bukti', $pembayaran));

        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_admin_can_view_legacy_public_proof_file(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        [$admin, $tagihan, $pembayaran] = $this->makePayment();
        $path = UploadedFile::fake()->image('bukti-lama.png', 120, 120)->store('pembayaran', 'public');
        $pembayaran->update(['bukti_pembayaran' => $path, 'metode' => 'transfer']);

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.bukti', $pembayaran))
            ->assertOk();
    }

    public function test_warga_cannot_access_admin_payment_proof(): void
    {
        Storage::fake('local');

        [$admin, $tagihan, $pembayaran] = $this->makePayment();
        $path = UploadedFile::fake()->image('bukti.png', 120, 120)->store('pembayaran', 'local');
        $pembayaran->update(['bukti_pembayaran' => $path]);

        $wargaUser = $tagihan->warga->user;

        $this->actingAs($wargaUser)
            ->get(route('admin.pembayaran.bukti', $pembayaran))
            ->assertForbidden();
    }

    public function test_admin_cannot_manually_verify_midtrans_payment_and_can_sync_status(): void
    {
        Http::preventStrayRequests();
        config()->set('services.midtrans.server_key', 'SB-Mid-server-admin');
        config()->set('services.midtrans.client_key', 'SB-Mid-client-admin');
        config()->set('services.midtrans.is_production', false);

        [$admin, $tagihan, $pembayaran] = $this->makePayment();
        $pembayaran->update([
            'metode' => 'transfer',
            'payment_channel' => 'midtrans_va',
            'gateway_snap_token' => 'snap-adm-123',
            'gateway_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.pembayaran.verifikasi', $pembayaran))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->post(route('admin.pembayaran.tolak', $pembayaran), ['catatan' => 'Coba tolak manual'])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pembayarans', [
            'id' => $pembayaran->id,
            'status' => 'menunggu_verifikasi',
        ]);

        Http::fake([
            'api.sandbox.midtrans.com/v2/*' => Http::response([
                'order_id' => $pembayaran->kode_transaksi,
                'status_code' => '200',
                'gross_amount' => '15000.00',
                'transaction_status' => 'settlement',
                'transaction_id' => 'mid-adm-sync-1',
                'payment_type' => 'bank_transfer',
                'va_numbers' => [['bank' => 'bni', 'va_number' => '988001122']],
            ], 200),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertSee('Sinkronkan Midtrans', false);

        $this->actingAs($admin)
            ->post(route('admin.pembayaran.sync-midtrans', $pembayaran))
            ->assertRedirect(route('admin.pembayaran.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pembayarans', [
            'id' => $pembayaran->id,
            'status' => 'terverifikasi',
            'gateway_va_number' => 'BNI 988001122',
        ]);
        $this->assertDatabaseHas('tagihans', [
            'id' => $tagihan->id,
            'status' => 'lunas',
        ]);
    }

    public function test_admin_sees_midtrans_mismatch_warning_banner_when_keys_mismatch_mode(): void
    {
        config()->set('services.midtrans.server_key', 'Mid-server-prod-key-example');
        config()->set('services.midtrans.client_key', 'Mid-client-prod-key-example');
        config()->set('services.midtrans.is_production', false);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertSee('Perhatian Konfigurasi Midtrans', false)
            ->assertSee('MIDTRANS_IS_PRODUCTION=false', false)
            ->assertDontSee('Mid-server-prod-key-example', false);
    }
}
