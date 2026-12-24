<?php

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

class WargaPembayaranTest extends TestCase
{
    use RefreshDatabase;

    private function makeTagihan(string $kodeWarga = 'WG-PAY'): array
    {
        $user = User::factory()->create(['role' => 'warga']);

        $warga = Warga::create([
            'user_id' => $user->id,
            'kode_warga' => $kodeWarga,
            'nama' => 'Warga Pembayaran',
            'nik' => null,
            'alamat' => 'Alamat Uji',
            'rt' => '01',
            'rw' => '02',
            'no_telepon' => '081234567890',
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

        $tagihan = Tagihan::create([
            'nomor_tagihan' => 'TG-' . $kodeWarga,
            'warga_id' => $warga->id,
            'iuran_id' => $iuran->id,
            'periode' => '2026-12-01',
            'nominal' => 15000,
            'tanggal_jatuh_tempo' => '2026-12-10',
            'status' => 'belum_bayar',
        ]);

        return [$user, $warga, $tagihan];
    }

    public function test_warga_cannot_pay_other_warga_tagihan(): void
    {
        [$owner, $warga, $tagihan] = $this->makeTagihan();

        $other = User::factory()->create(['role' => 'warga']);

        $this->actingAs($other)
            ->get(route('warga.pembayaran.create', $tagihan))
            ->assertForbidden();
    }

    public function test_payment_requires_exact_nominal_and_rejects_qris_method(): void
    {
        [$user, $warga, $tagihan] = $this->makeTagihan();

        $this->actingAs($user)
            ->post(route('warga.pembayaran.store', $tagihan), [
                'jumlah_bayar' => 15000,
                'metode' => 'qris',
            ])
            ->assertSessionHasErrors(['metode']);

        $this->actingAs($user)
            ->post(route('warga.pembayaran.store', $tagihan), [
                'jumlah_bayar' => 10000,
                'metode' => 'tunai',
            ])
            ->assertSessionHasErrors(['jumlah_bayar']);

        $this->assertDatabaseCount('pembayarans', 0);
    }

    public function test_warga_can_submit_tunai_payment_with_proof_and_status_is_waiting(): void
    {
        Storage::fake('local');

        [$user, $warga, $tagihan] = $this->makeTagihan();

        $this->actingAs($user)
            ->post(route('warga.pembayaran.store', $tagihan), [
                'jumlah_bayar' => 15000,
                'metode' => 'tunai',
                'bukti_pembayaran' => UploadedFile::fake()->image('bukti.png', 100, 100),
            ])
            ->assertRedirect(route('warga.dashboard'));

        $this->assertDatabaseCount('pembayarans', 1);

        $this->assertDatabaseHas('pembayarans', [
            'tagihan_id' => $tagihan->id,
            'jumlah_bayar' => 15000,
            'metode' => 'tunai',
            'payment_channel' => 'manual',
            'status' => 'menunggu_verifikasi',
        ]);

        $this->assertDatabaseHas('tagihans', [
            'id' => $tagihan->id,
            'status' => 'menunggu_verifikasi',
        ]);

        Storage::disk('local')->assertExists(
            Pembayaran::first()->bukti_pembayaran
        );
    }

    public function test_transfer_fails_safely_when_midtrans_keys_are_not_configured(): void
    {
        config()->set('services.midtrans.server_key', null);
        config()->set('services.midtrans.client_key', null);

        [$user, $warga, $tagihan] = $this->makeTagihan('WG-NO-KEY');

        $this->actingAs($user)
            ->post(route('warga.pembayaran.store', $tagihan), [
                'jumlah_bayar' => 15000,
                'metode' => 'transfer',
            ])
            ->assertSessionHasErrors(['metode']);

        $this->assertDatabaseCount('pembayarans', 0);
        $this->assertDatabaseHas('tagihans', [
            'id' => $tagihan->id,
            'status' => 'belum_bayar',
        ]);
    }

    public function test_transfer_rejects_safely_when_production_keys_used_in_sandbox_mode(): void
    {
        Http::preventStrayRequests();
        Http::fake();
        config()->set('services.midtrans.server_key', 'Mid-server-prod-key-example');
        config()->set('services.midtrans.client_key', 'Mid-client-prod-key-example');
        config()->set('services.midtrans.is_production', false);

        [$user, $warga, $tagihan] = $this->makeTagihan('WG-MISMATCH');

        $this->actingAs($user)
            ->post(route('warga.pembayaran.store', $tagihan), [
                'jumlah_bayar' => 15000,
                'metode' => 'transfer',
            ])
            ->assertSessionHasErrors(['metode']);

        Http::assertNothingSent();
        $this->assertDatabaseCount('pembayarans', 0);
        $this->assertDatabaseHas('tagihans', [
            'id' => $tagihan->id,
            'status' => 'belum_bayar',
        ]);
    }

    public function test_transfer_rejects_safely_when_server_and_client_keys_are_swapped(): void
    {
        Http::preventStrayRequests();
        Http::fake();
        config()->set('services.midtrans.server_key', 'SB-Mid-client-swapped');
        config()->set('services.midtrans.client_key', 'SB-Mid-server-swapped');
        config()->set('services.midtrans.is_production', false);

        [$user, $warga, $tagihan] = $this->makeTagihan('WG-SWAPPED');

        $this->actingAs($user)
            ->post(route('warga.pembayaran.store', $tagihan), [
                'jumlah_bayar' => 15000,
                'metode' => 'transfer',
            ])
            ->assertSessionHasErrors(['metode']);

        Http::assertNothingSent();
        $this->assertDatabaseCount('pembayarans', 0);
    }

    public function test_transfer_creates_midtrans_va_snap_transaction_and_redirects_to_checkout(): void
    {
        Http::preventStrayRequests();
        config()->set('services.midtrans.server_key', 'SB-Mid-server-test-key');
        config()->set('services.midtrans.client_key', 'SB-Mid-client-test-key');
        config()->set('services.midtrans.is_production', false);

        Http::fake([
            'app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-123',
            ], 201),
        ]);

        [$user, $warga, $tagihan] = $this->makeTagihan('WG-MID-01');

        $response = $this->actingAs($user)
            ->post(route('warga.pembayaran.store', $tagihan), [
                'jumlah_bayar' => 15000,
                'metode' => 'transfer',
            ]);

        $pembayaran = Pembayaran::firstOrFail();
        $response->assertRedirect(route('warga.pembayaran.show', $pembayaran));

        $this->assertSame('transfer', $pembayaran->metode);
        $this->assertSame('midtrans_va', $pembayaran->payment_channel);
        $this->assertSame('snap-token-123', $pembayaran->gateway_snap_token);
        $this->assertSame('menunggu_verifikasi', $pembayaran->status);

        $this->assertDatabaseHas('tagihans', [
            'id' => $tagihan->id,
            'status' => 'menunggu_verifikasi',
        ]);

        $recorded = Http::recorded();
        $this->assertCount(1, $recorded);
        $payload = $recorded[0][0]->data();
        $this->assertSame($pembayaran->kode_transaksi, $payload['transaction_details']['order_id']);
        $this->assertSame(15000, $payload['transaction_details']['gross_amount']);
        $this->assertContains('bca_va', $payload['enabled_payments']);
        $this->assertContains('bni_va', $payload['enabled_payments']);
        $this->assertContains('bri_va', $payload['enabled_payments']);

        $this->actingAs($user)
            ->get(route('warga.pembayaran.show', $pembayaran))
            ->assertOk()
            ->assertSee('Pembayaran Transfer Midtrans')
            ->assertSee('snap-token-123', false);
    }

    public function test_midtrans_webhook_verifies_signature_and_marks_tagihan_lunas(): void
    {
        config()->set('services.midtrans.server_key', 'SB-Mid-server-secret');
        config()->set('services.midtrans.signature_key', null);

        [$user, $warga, $tagihan] = $this->makeTagihan('WG-WH-01');

        $pembayaran = Pembayaran::create([
            'kode_transaksi' => 'TRX-20261214-MID00001',
            'tagihan_id' => $tagihan->id,
            'tanggal_bayar' => now(),
            'jumlah_bayar' => 15000,
            'metode' => 'transfer',
            'payment_channel' => 'midtrans_va',
            'gateway_snap_token' => 'snap-token-abc',
            'gateway_status' => 'pending',
            'status' => 'menunggu_verifikasi',
        ]);
        $tagihan->update(['status' => 'menunggu_verifikasi']);

        $payload = [
            'order_id' => $pembayaran->kode_transaksi,
            'status_code' => '200',
            'gross_amount' => '15000.00',
            'transaction_status' => 'settlement',
            'transaction_id' => 'mid-tx-999',
            'payment_type' => 'bank_transfer',
            'va_numbers' => [['bank' => 'bca', 'va_number' => '1234567890']],
        ];

        $this->postJson(route('midtrans.notification'), array_merge($payload, [
            'signature_key' => 'invalid-signature',
        ]))->assertForbidden();

        $this->assertDatabaseHas('pembayarans', [
            'id' => $pembayaran->id,
            'status' => 'menunggu_verifikasi',
        ]);

        $validSignature = hash('sha512', $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . 'SB-Mid-server-secret');

        $this->postJson(route('midtrans.notification'), array_merge($payload, [
            'signature_key' => $validSignature,
        ]))->assertOk()
            ->assertJsonFragment([
                'status' => 'ok',
                'payment_status' => 'terverifikasi',
            ]);

        $this->assertDatabaseHas('pembayarans', [
            'id' => $pembayaran->id,
            'status' => 'terverifikasi',
            'gateway_status' => 'settlement',
            'gateway_va_number' => 'BCA 1234567890',
        ]);

        $this->assertDatabaseHas('tagihans', [
            'id' => $tagihan->id,
            'status' => 'lunas',
        ]);
    }

    public function test_midtrans_expire_webhook_resets_tagihan_so_warga_can_pay_again(): void
    {
        config()->set('services.midtrans.server_key', 'SB-Mid-server-secret');
        config()->set('services.midtrans.signature_key', null);

        [$user, $warga, $tagihan] = $this->makeTagihan('WG-WH-EXP');

        $pembayaran = Pembayaran::create([
            'kode_transaksi' => 'TRX-20261214-EXP00001',
            'tagihan_id' => $tagihan->id,
            'tanggal_bayar' => now(),
            'jumlah_bayar' => 15000,
            'metode' => 'transfer',
            'payment_channel' => 'midtrans_va',
            'gateway_snap_token' => 'snap-token-exp',
            'gateway_status' => 'pending',
            'status' => 'menunggu_verifikasi',
        ]);
        $tagihan->update(['status' => 'menunggu_verifikasi']);

        $payload = [
            'order_id' => $pembayaran->kode_transaksi,
            'status_code' => '202',
            'gross_amount' => '15000.00',
            'transaction_status' => 'expire',
            'payment_type' => 'bank_transfer',
        ];
        $payload['signature_key'] = hash('sha512', $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . 'SB-Mid-server-secret');

        $this->postJson(route('midtrans.notification'), $payload)
            ->assertOk()
            ->assertJsonFragment(['payment_status' => 'ditolak']);

        $this->assertDatabaseHas('tagihans', [
            'id' => $tagihan->id,
            'status' => 'belum_bayar',
        ]);
    }

    public function test_warga_cannot_upload_executable_as_proof(): void
    {
        Storage::fake('local');

        [$user, $warga, $tagihan] = $this->makeTagihan('WG-SEC-PAY');

        $this->actingAs($user)
            ->post(route('warga.pembayaran.store', $tagihan), [
                'jumlah_bayar' => 15000,
                'metode' => 'tunai',
                'bukti_pembayaran' => UploadedFile::fake()->create(
                    'malware.php',
                    100,
                    'application/x-httpd-php'
                ),
            ])
            ->assertSessionHasErrors(['bukti_pembayaran']);

        $this->assertDatabaseCount('pembayarans', 0);
    }

    public function test_payment_form_displays_tunai_and_midtrans_transfer_without_qris(): void
    {
        [$user, $warga, $tagihan] = $this->makeTagihan('WG-UI-GUIDE');

        $this->actingAs($user)
            ->get(route('warga.pembayaran.create', $tagihan))
            ->assertOk()
            ->assertSee('Virtual Account via Midtrans', false)
            ->assertSee('Panduan Pembayaran Tunai', false)
            ->assertSee('Sahabat Sampah', false)
            ->assertDontSee('QRIS', false);
    }

    public function test_warga_payment_owner_check_handles_stringified_warga_id(): void
    {
        [$user, $warga, $tagihan] = $this->makeTagihan('WG-CAST-403');
        [$otherUser] = $this->makeTagihan('WG-CAST-OTHER');

        // Simulate a PDO driver returning bigint foreign keys as string.
        $tagihan->setRawAttributes(array_merge($tagihan->getAttributes(), [
            'warga_id' => (string) $warga->id,
        ]), true);

        $this->assertSame((int) $warga->id, $tagihan->warga_id);

        $this->actingAs($user)
            ->get(route('warga.pembayaran.create', $tagihan))
            ->assertOk();

        $this->actingAs($otherUser)
            ->get(route('warga.pembayaran.create', $tagihan))
            ->assertForbidden();
    }
}
