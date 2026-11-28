<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\User;
use App\Services\ReservationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        config()->set('payment.qris', [
            'image' => null,
            'merchant_name' => 'Klinik Sehat',
        ]);
        config()->set('payment.bank', [
            'name' => 'Bank Contoh',
            'account_number' => '0000000000',
            'account_name' => 'Klinik Sehat',
        ]);
    }

    public function test_patient_can_open_payment_page_after_booking(): void
    {
        $pasien = Pasien::factory()->create();
        $dokter = Dokter::factory()->create();
        $jadwal = JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);

        $this->actingAs($pasien->user)
            ->post(route('pasien.reservasi.store'), [
                'id_jadwal' => $jadwal->id_jadwal,
                'keluhan' => 'Sakit kepala sejak dua hari lalu.',
            ])
            ->assertSessionHasNoErrors();

        $reservasi = Reservasi::query()->firstOrFail();

        $this->actingAs($pasien->user)
            ->get(route('pasien.pembayaran.show', $reservasi))
            ->assertOk()
            ->assertSee($reservasi->no_reservasi)
            ->assertSee($pasien->nama)
            ->assertSee($dokter->nama_dokter);

        $this->assertDatabaseHas('pembayaran', [
            'id_reservasi' => $reservasi->id_reservasi,
            'id_pasien' => $pasien->id_pasien,
            'nominal' => $dokter->biaya_konsultasi,
            'status_pembayaran' => Pembayaran::STATUS_PENDING->value,
        ]);
    }

    public function test_payment_page_displays_qris_and_bank_details_with_amount(): void
    {
        [$pasien, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);

        $this->actingAs($pasien->user)
            ->get(route('pasien.pembayaran.show', $reservasi))
            ->assertOk()
            ->assertSee('QRIS')
            ->assertSee('Transfer Bank')
            ->assertSee('Bank Contoh')
            ->assertSee('0000000000')
            ->assertSee('Klinik Sehat')
            ->assertSee('Rp '.number_format((float) $pembayaran->nominal, 0, ',', '.'));
    }

    public function test_patient_can_select_transfer_and_upload_valid_proof(): void
    {
        [$pasien, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);

        $this->unggahBukti($pembayaran, $pasien->user, Pembayaran::METODE_TRANSFER->value)
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $pembayaran->refresh();

        $this->assertSame(Pembayaran::STATUS_MENUNGGU, $pembayaran->status_pembayaran);
        $this->assertSame(Pembayaran::METODE_TRANSFER, $pembayaran->metode_pembayaran);
        $this->assertNotNull($pembayaran->waktu_pembayaran);
        $this->assertNotNull($pembayaran->bukti_pembayaran);
        Storage::disk('local')->assertExists($pembayaran->bukti_pembayaran);
    }

    public function test_system_rejects_disallowed_file_format(): void
    {
        [$pasien, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);

        $this->unggahBukti(
            $pembayaran,
            $pasien->user,
            Pembayaran::METODE_QRIS->value,
            UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf')
        )->assertSessionHasErrors('bukti_pembayaran');

        $this->assertSame(Pembayaran::STATUS_PENDING, $pembayaran->fresh()->status_pembayaran);
        $this->assertNull($pembayaran->fresh()->bukti_pembayaran);
    }

    public function test_system_rejects_file_larger_than_two_megabytes(): void
    {
        [$pasien, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);

        $this->unggahBukti(
            $pembayaran,
            $pasien->user,
            Pembayaran::METODE_QRIS->value,
            UploadedFile::fake()->image('bukti.jpg', 800, 600)->size(3000)
        )->assertSessionHasErrors('bukti_pembayaran');

        $this->assertSame(Pembayaran::STATUS_PENDING, $pembayaran->fresh()->status_pembayaran);
    }

    public function test_admin_can_view_payment_list_detail_and_proof(): void
    {
        [$pasien, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);
        $this->unggahBukti($pembayaran, $pasien->user);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertSee($reservasi->no_reservasi)
            ->assertSee($pasien->nama);

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.show', $pembayaran))
            ->assertOk()
            ->assertSee($reservasi->no_reservasi)
            ->assertSee('Verifikasi Pembayaran');

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.bukti', $pembayaran))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_admin_can_verify_payment_and_confirm_reservation(): void
    {
        [$pasien, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);
        $this->unggahBukti($pembayaran, $pasien->user);
        $admin = User::factory()->admin()->create();

        $nomorReservasi = $reservasi->no_reservasi;
        $nomorAntrean = $reservasi->no_antrean;

        $this->actingAs($admin)
            ->patch(route('admin.pembayaran.verify', $pembayaran))
            ->assertSessionHasNoErrors();

        $pembayaran->refresh();
        $reservasi->refresh();

        $this->assertSame(Pembayaran::STATUS_TERVERIFIKASI, $pembayaran->status_pembayaran);
        $this->assertNotNull($pembayaran->waktu_verifikasi);
        $this->assertSame($admin->id, $pembayaran->verified_by);
        $this->assertSame(Reservasi::VERIFIKASI_SUDAH, $reservasi->status_verifikasi);
        $this->assertSame($nomorReservasi, $reservasi->no_reservasi);
        $this->assertSame($nomorAntrean, $reservasi->no_antrean);
    }

    public function test_verification_is_idempotent_and_cannot_be_repeated(): void
    {
        [$pasien, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);
        $this->unggahBukti($pembayaran, $pasien->user);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->patch(route('admin.pembayaran.verify', $pembayaran));
        $waktuPertama = $pembayaran->fresh()->waktu_verifikasi;

        $this->actingAs($admin)
            ->patch(route('admin.pembayaran.verify', $pembayaran))
            ->assertSessionHas('info');

        $this->assertSame(Pembayaran::STATUS_TERVERIFIKASI, $pembayaran->fresh()->status_pembayaran);
        $this->assertTrue($pembayaran->fresh()->waktu_verifikasi->equalTo($waktuPertama));
    }

    public function test_admin_can_reject_payment_with_reason_and_patient_can_see_it(): void
    {
        [$pasien, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);
        $this->unggahBukti($pembayaran, $pasien->user);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->patch(route('admin.pembayaran.reject', $pembayaran), [
                'alasan_penolakan' => 'Nominal pada bukti tidak sesuai dengan tagihan.',
            ])
            ->assertSessionHasNoErrors();

        $pembayaran->refresh();

        $this->assertSame(Pembayaran::STATUS_DITOLAK, $pembayaran->status_pembayaran);
        $this->assertSame('Nominal pada bukti tidak sesuai dengan tagihan.', $pembayaran->alasan_penolakan);

        $this->actingAs($pasien->user)
            ->get(route('pasien.pembayaran.show', $reservasi))
            ->assertOk()
            ->assertSee('Nominal pada bukti tidak sesuai dengan tagihan.');
    }

    public function test_patient_can_reupload_proof_after_rejection(): void
    {
        [$pasien, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);
        $this->unggahBukti($pembayaran, $pasien->user);
        $pathLama = $pembayaran->fresh()->bukti_pembayaran;

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->patch(route('admin.pembayaran.reject', $pembayaran), [
            'alasan_penolakan' => 'Gambar bukti kurang jelas.',
        ]);

        $this->unggahBukti($pembayaran, $pasien->user, Pembayaran::METODE_QRIS->value)
            ->assertSessionHasNoErrors();

        $pembayaran->refresh();

        $this->assertSame(Pembayaran::STATUS_MENUNGGU, $pembayaran->status_pembayaran);
        $this->assertNull($pembayaran->alasan_penolakan);
        $this->assertNotSame($pathLama, $pembayaran->bukti_pembayaran);
        Storage::disk('local')->assertMissing($pathLama);
        Storage::disk('local')->assertExists($pembayaran->bukti_pembayaran);
    }

    public function test_reservation_status_changes_only_after_verification(): void
    {
        [, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);
        $this->unggahBukti($pembayaran, $reservasi->pasien->user);

        $this->assertSame(Reservasi::VERIFIKASI_BELUM, $reservasi->fresh()->status_verifikasi);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.pembayaran.verify', $pembayaran));

        $this->assertSame(Reservasi::VERIFIKASI_SUDAH, $reservasi->fresh()->status_verifikasi);
        $this->assertSame(Reservasi::STATUS_BERHASIL, $reservasi->fresh()->status_reservasi);
    }

    public function test_reservation_and_queue_numbers_are_unique_and_not_reissued(): void
    {
        $dokter = Dokter::factory()->create();
        $jadwal = JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);

        foreach (range(1, 2) as $index) {
            $pasien = Pasien::factory()->create();
            $this->actingAs($pasien->user)->post(route('pasien.reservasi.store'), [
                'id_jadwal' => $jadwal->id_jadwal,
                'keluhan' => 'Keluhan nomor '.$index.' untuk pengujian antrean.',
            ])->assertSessionHasNoErrors()->assertSessionHas('success');
        }

        $daftarReservasi = Reservasi::query()->orderBy('id_reservasi')->get();

        $this->assertCount(2, $daftarReservasi);
        $this->assertNotSame($daftarReservasi[0]->no_reservasi, $daftarReservasi[1]->no_reservasi);
        $this->assertNotSame($daftarReservasi[0]->no_antrean, $daftarReservasi[1]->no_antrean);

        $admin = User::factory()->admin()->create();
        $service = app(ReservationService::class);
        $nomor = [];

        foreach ($daftarReservasi as $item) {
            $pembayaran = $this->pembayaranUntuk($item);
            $this->unggahBukti($pembayaran, $item->pasien->user);
            $this->actingAs($admin)->patch(route('admin.pembayaran.verify', $pembayaran));
            $nomor[$item->id_reservasi] = [$item->fresh()->no_reservasi, $item->fresh()->no_antrean];
        }

        foreach ($daftarReservasi as $item) {
            $service->issueNumbersIfMissing($item->fresh());
            $this->assertSame($nomor[$item->id_reservasi], [$item->fresh()->no_reservasi, $item->fresh()->no_antrean]);
        }

        $this->assertSame(2, Reservasi::query()->distinct('no_antrean')->count('no_antrean'));
    }

    public function test_patient_cannot_access_or_upload_other_patients_payment(): void
    {
        [$pemilik, , , $reservasi] = $this->buatReservasi();
        $lain = Pasien::factory()->create();
        $pembayaran = $this->pembayaranUntuk($reservasi);
        $this->unggahBukti($pembayaran, $pemilik->user);

        $this->actingAs($lain->user)
            ->get(route('pasien.pembayaran.show', $reservasi))
            ->assertForbidden();

        $this->actingAs($lain->user)
            ->get(route('pasien.pembayaran.bukti', $pembayaran))
            ->assertForbidden();

        $this->actingAs($lain->user)
            ->post(route('pasien.pembayaran.upload', $pembayaran), [
                'metode_pembayaran' => Pembayaran::METODE_QRIS->value,
                'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg', 400, 400),
            ])
            ->assertForbidden();
    }

    public function test_patient_cannot_verify_or_reject_payment(): void
    {
        [$pasien, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);
        $this->unggahBukti($pembayaran, $pasien->user);

        $this->actingAs($pasien->user)
            ->patch(route('admin.pembayaran.verify', $pembayaran))
            ->assertForbidden();

        $this->actingAs($pasien->user)
            ->patch(route('admin.pembayaran.reject', $pembayaran), ['alasan_penolakan' => 'Tidak disetujui.'])
            ->assertForbidden();

        $this->assertSame(Pembayaran::STATUS_MENUNGGU, $pembayaran->fresh()->status_pembayaran);
    }

    public function test_doctor_only_sees_patients_with_verified_payment(): void
    {
        $dokter = Dokter::factory()->create();
        [$pasienSatu, , , $reservasiSatu] = $this->buatReservasi(null, $dokter);
        [$pasienDua, , , $reservasiDua] = $this->buatReservasi(null, $dokter);

        $pembayaranSatu = $this->pembayaranUntuk($reservasiSatu);
        $pembayaranDua = $this->pembayaranUntuk($reservasiDua);
        $this->unggahBukti($pembayaranSatu, $pasienSatu->user);
        $this->unggahBukti($pembayaranDua, $pasienDua->user);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.pembayaran.verify', $pembayaranSatu));

        $this->actingAs($dokter->user)
            ->get(route('dokter.konsultasi.index'))
            ->assertOk()
            ->assertSee($pasienSatu->nama)
            ->assertDontSee($pasienDua->nama);
    }

    public function test_patient_can_view_payment_history_and_confirmation(): void
    {
        [$pasien, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);
        $this->unggahBukti($pembayaran, $pasien->user);
        $this->actingAs(User::factory()->admin()->create())->patch(route('admin.pembayaran.verify', $pembayaran));

        $this->actingAs($pasien->user)
            ->get(route('pasien.pembayaran.index'))
            ->assertOk()
            ->assertSee($reservasi->no_reservasi)
            ->assertSee('Terverifikasi');

        $this->actingAs($pasien->user)
            ->get(route('pasien.reservasi.berhasil', $reservasi))
            ->assertOk()
            ->assertSee($reservasi->no_antrean_format)
            ->assertSee('Lanjutkan Pembayaran');
    }

    public function test_guest_cannot_access_payment_pages(): void
    {
        [, , , $reservasi] = $this->buatReservasi();

        $this->get(route('pasien.pembayaran.show', $reservasi))
            ->assertRedirect(route('login'));

        $this->get(route('admin.pembayaran.index'))
            ->assertRedirect(route('login'));
    }

    public function test_pending_payment_cannot_be_verified(): void
    {
        [, , , $reservasi] = $this->buatReservasi();
        $pembayaran = $this->pembayaranUntuk($reservasi);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.pembayaran.verify', $pembayaran))
            ->assertSessionHas('error');

        $this->assertSame(Pembayaran::STATUS_PENDING, $pembayaran->fresh()->status_pembayaran);
    }

    /**
     * @return array{Pasien, Dokter, JadwalPraktik, Reservasi}
     */
    private function buatReservasi(?Pasien $pasien = null, ?Dokter $dokter = null, ?JadwalPraktik $jadwal = null): array
    {
        $pasien ??= Pasien::factory()->create();
        $dokter ??= Dokter::factory()->create();
        $jadwal ??= JadwalPraktik::factory()->create(['id_dokter' => $dokter->id_dokter]);

        $reservasi = Reservasi::factory()
            ->forSchedule($jadwal)
            ->create(['id_pasien' => $pasien->id_pasien]);

        return [$pasien, $dokter, $jadwal, $reservasi];
    }

    private function pembayaranUntuk(Reservasi $reservasi): Pembayaran
    {
        return $reservasi->pembayaran()->firstOrCreate([], [
            'id_pasien' => $reservasi->id_pasien,
            'metode_pembayaran' => Pembayaran::METODE_QRIS->value,
            'nominal' => (float) ($reservasi->dokter?->biaya_konsultasi ?? 0),
            'status_pembayaran' => Pembayaran::STATUS_PENDING->value,
        ]);
    }

    private function unggahBukti(
        Pembayaran $pembayaran,
        User $user,
        string $metode = 'QRIS',
        ?UploadedFile $berkas = null
    ): TestResponse {
        return $this->actingAs($user)->post(route('pasien.pembayaran.upload', $pembayaran), [
            'metode_pembayaran' => $metode,
            'bukti_pembayaran' => $berkas ?? UploadedFile::fake()->image('bukti.jpg', 600, 400),
        ]);
    }
}
