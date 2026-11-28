<?php

namespace Tests\Feature;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_midtrans_token_endpoint_returns_503_when_disabled(): void
    {
        config(['payment.midtrans.enabled' => false]);

        $reservasi = Reservasi::factory()->create();
        $pembayaran = Pembayaran::factory()->forReservasi($reservasi)->create();
        $user = $reservasi->pasien->user;

        $this->actingAs($user)
            ->postJson(route('pasien.pembayaran.midtrans.token', $pembayaran))
            ->assertStatus(503);
    }

    public function test_midtrans_webhook_rejects_invalid_signature(): void
    {
        config(['payment.midtrans.server_key' => 'test-server-key']);

        $this->postJson(route('midtrans.webhook'), [
            'order_id' => 'PAY-1-20261128120000-ABCD',
            'status_code' => '200',
            'gross_amount' => '150000.00',
            'signature_key' => 'invalid',
            'transaction_status' => 'settlement',
        ])->assertStatus(400);
    }

    public function test_midtrans_webhook_verifies_payment_and_reservation(): void
    {
        config(['payment.midtrans.server_key' => 'test-server-key']);

        $reservasi = Reservasi::factory()->create([
            'status_reservasi' => Reservasi::STATUS_BERHASIL,
            'status_verifikasi' => Reservasi::VERIFIKASI_BELUM,
        ]);
        $pembayaran = Pembayaran::factory()->forReservasi($reservasi)->create([
            'status_pembayaran' => Pembayaran::STATUS_PENDING,
            'payment_gateway' => 'midtrans',
            'gateway_order_id' => 'PAY-TEST-001',
            'nominal' => 150000,
        ]);

        $signature = hash('sha512', 'PAY-TEST-001200150000.00test-server-key');

        $this->postJson(route('midtrans.webhook'), [
            'order_id' => 'PAY-TEST-001',
            'status_code' => '200',
            'gross_amount' => '150000.00',
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'trx-123',
        ])->assertOk();

        $pembayaran->refresh();
        $reservasi->refresh();

        $this->assertSame(Pembayaran::STATUS_TERVERIFIKASI, $pembayaran->status_pembayaran);
        $this->assertSame(Reservasi::VERIFIKASI_SUDAH, $reservasi->status_verifikasi);
        $this->assertSame('midtrans', $pembayaran->payment_gateway);
    }
}
