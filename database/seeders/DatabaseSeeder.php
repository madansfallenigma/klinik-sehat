<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Admin Klinik Sehat',
            'email' => 'admin@kliniksehat.test',
            'password' => 'password',
            'no_telepon' => '02112345678',
            'hak_akses' => User::ROLE_ADMIN,
        ]);

        $pasienUtama = $this->buatPasien(
            'Budi Hartono',
            'pasien@kliniksehat.test',
            '081234567890',
            '3171011205900001',
            'Laki-laki',
            '1990-05-12',
            'Jl. Melati No. 8, Jakarta Selatan'
        );

        $siti = $this->buatPasien(
            'Siti Aminah',
            'siti@kliniksehat.test',
            '081298765432',
            '3171012108880002',
            'Perempuan',
            '1988-08-21',
            'Jl. Kenanga No. 14, Jakarta Timur'
        );

        $rina = $this->buatPasien(
            'Rina Wulandari',
            'rina@kliniksehat.test',
            '081377788899',
            '3171011402950003',
            'Perempuan',
            '1995-02-14',
            'Jl. Anggrek No. 21, Depok'
        );

        $ahmad = $this->buatPasien(
            'Ahmad Fauzi',
            'ahmad@kliniksehat.test',
            '081355566677',
            '3171010311820004',
            'Laki-laki',
            '1982-11-03',
            'Jl. Cempaka No. 5, Bekasi'
        );

        $maya = $this->buatPasien(
            'Maya Putri',
            'maya@kliniksehat.test',
            '081399900011',
            '3171013006000005',
            'Perempuan',
            '2000-06-30',
            'Jl. Dahlia No. 17, Tangerang'
        );

        $andi = $this->buatDokter(
            'dr. Andi Pratama',
            'dr.andi@kliniksehat.test',
            '081211112222',
            'Dokter Umum',
            'Laki-laki',
            'Dokter umum dengan pengalaman lebih dari 8 tahun dalam pelayanan kesehatan primer, pemeriksaan umum, dan konsultasi kesehatan keluarga.',
            150000,
            4.8
        );

        $sari = $this->buatDokter(
            'dr. Sari Dewi, Sp.A',
            'dr.sari@kliniksehat.test',
            '081233334444',
            'Spesialis Anak',
            'Perempuan',
            'Spesialis anak dengan pengalaman konsultasi tumbuh kembang, imunisasi, dan penanganan keluhan kesehatan anak.',
            200000,
            4.9
        );

        $budi = $this->buatDokter(
            'dr. Budi Santoso, Sp.PD',
            'dr.budi@kliniksehat.test',
            '081255556666',
            'Penyakit Dalam',
            'Laki-laki',
            'Spesialis penyakit dalam dengan pengalaman penanganan keluhan kronis, pemeriksaan lanjutan, dan konsultasi kesehatan dewasa.',
            250000,
            4.7
        );

        $dewi = $this->buatDokter(
            'drg. Dewi Lestari',
            'drg.dewi@kliniksehat.test',
            '081277778888',
            'Dokter Gigi',
            'Perempuan',
            'Dokter gigi dengan pengalaman pemeriksaan gigi dan mulut, konsultasi perawatan, serta tindakan dasar.',
            175000,
            4.6
        );

        $hariIni = today();
        $besok = today()->addDay();
        $duaHari = today()->addDays(2);
        $tigaHari = today()->addDays(3);
        $limaHari = today()->addDays(5);
        $tujuhHari = today()->addDays(7);
        $semingguLalu = today()->subDays(7);
        $duaMingguLalu = today()->subDays(14);

        $jadwal = [];

        $jadwal['andi_hari_ini'] = $this->buatJadwal($andi, $hariIni, '08:00', '11:00', 8);
        $jadwal['sari_hari_ini'] = $this->buatJadwal($sari, $hariIni, '13:00', '16:00', 6);
        $jadwal['budi_hari_ini'] = $this->buatJadwal($budi, $hariIni, '16:00', '19:00', 8);
        $jadwal['dewi_hari_ini'] = $this->buatJadwal($dewi, $hariIni, '09:00', '12:00', 5);

        $jadwal['andi_besok'] = $this->buatJadwal($andi, $besok, '16:00', '19:00', 6);
        $jadwal['sari_besok'] = $this->buatJadwal($sari, $besok, '09:00', '12:00', 8);
        $jadwal['budi_besok'] = $this->buatJadwal($budi, $besok, '13:00', '16:00', 6);
        $jadwal['dewi_besok'] = $this->buatJadwal($dewi, $besok, '13:00', '16:00', 5);

        $jadwal['andi_dua_hari'] = $this->buatJadwal($andi, $duaHari, '09:00', '12:00', 3);
        $jadwal['sari_dua_hari'] = $this->buatJadwal($sari, $duaHari, '16:00', '19:00', 6);
        $jadwal['budi_dua_hari'] = $this->buatJadwal($budi, $duaHari, '09:00', '12:00', 8);
        $jadwal['dewi_dua_hari'] = $this->buatJadwal($dewi, $duaHari, '16:00', '19:00', 5);

        $jadwal['andi_tiga_hari'] = $this->buatJadwal($andi, $tigaHari, '13:00', '16:00', 8);
        $jadwal['sari_tiga_hari'] = $this->buatJadwal($sari, $tigaHari, '13:00', '16:00', 6);
        $jadwal['budi_tiga_hari'] = $this->buatJadwal($budi, $tigaHari, '16:00', '19:00', 6);
        $jadwal['dewi_tiga_hari'] = $this->buatJadwal($dewi, $tigaHari, '09:00', '12:00', 5);

        $jadwal['andi_lima_hari'] = $this->buatJadwal($andi, $limaHari, '09:00', '12:00', 8);
        $jadwal['sari_lima_hari'] = $this->buatJadwal($sari, $limaHari, '09:00', '12:00', 6);
        $jadwal['budi_lima_hari'] = $this->buatJadwal($budi, $limaHari, '13:00', '16:00', 6);
        $jadwal['dewi_lima_hari'] = $this->buatJadwal($dewi, $limaHari, '13:00', '16:00', 5);

        $jadwal['andi_tujuh_hari'] = $this->buatJadwal($andi, $tujuhHari, '16:00', '19:00', 6);
        $jadwal['sari_tujuh_hari'] = $this->buatJadwal($sari, $tujuhHari, '16:00', '19:00', 6);

        $jadwal['budi_seminggu_lalu'] = $this->buatJadwal($budi, $semingguLalu, '09:00', '12:00', 6);
        $jadwal['andi_dua_minggu_lalu'] = $this->buatJadwal($andi, $duaMingguLalu, '09:00', '12:00', 6);

        $admin = User::query()->where('hak_akses', User::ROLE_ADMIN)->firstOrFail();
        $nomorReservasi = 1;

        $buatReservasi = function (
            Pasien $pasien,
            JadwalPraktik $jadwal,
            string $keluhan,
            string $status = Reservasi::STATUS_BERHASIL,
            string $verifikasi = Reservasi::VERIFIKASI_BELUM,
            ?Carbon $dibuat = null
        ) use (&$nomorReservasi, $admin): Reservasi {
            $dibuat ??= now();
            $tanggalKonsultasi = $jadwal->tanggal_praktik->toDateString();
            $antrean = ((int) Reservasi::query()
                ->where('id_dokter', $jadwal->id_dokter)
                ->whereDate('tanggal_konsultasi', $tanggalKonsultasi)
                ->max('no_antrean')) + 1;

            $reservasi = Reservasi::create([
                'no_reservasi' => 'RSV-'.$dibuat->format('Ymd').'-'.str_pad((string) $nomorReservasi++, 4, '0', STR_PAD_LEFT),
                'id_pasien' => $pasien->id_pasien,
                'id_dokter' => $jadwal->id_dokter,
                'id_jadwal' => $jadwal->id_jadwal,
                'tanggal_reservasi' => $dibuat,
                'tanggal_konsultasi' => $tanggalKonsultasi,
                'keluhan' => $keluhan,
                'no_antrean' => $antrean,
                'status_reservasi' => $status,
                'status_verifikasi' => $verifikasi,
            ]);

            $terverifikasi = $verifikasi === Reservasi::VERIFIKASI_SUDAH;

            Pembayaran::create([
                'id_reservasi' => $reservasi->id_reservasi,
                'id_pasien' => $pasien->id_pasien,
                'metode_pembayaran' => Pembayaran::METODE_QRIS,
                'nominal' => (float) ($jadwal->dokter?->biaya_konsultasi ?? 0),
                'bukti_pembayaran' => null,
                'status_pembayaran' => $terverifikasi ? Pembayaran::STATUS_TERVERIFIKASI : Pembayaran::STATUS_PENDING,
                'waktu_pembayaran' => null,
                'waktu_verifikasi' => $terverifikasi ? $dibuat->copy()->subMinutes(10) : null,
                'verified_by' => $terverifikasi ? $admin->id : null,
            ]);

            return $reservasi;
        };

        $buatReservasi($pasienUtama, $jadwal['andi_hari_ini'], 'Demam dan batuk sejak tiga hari terakhir.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_SUDAH, now()->subHours(3));
        $buatReservasi($pasienUtama, $jadwal['andi_dua_hari'], 'Pemeriksaan kesehatan rutin dan konsultasi hasil pemeriksaan darah.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_SUDAH, now()->subDay());
        $buatReservasi($pasienUtama, $jadwal['sari_lima_hari'], 'Konsultasi keluhan ringan pada saluran pencernaan.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_BELUM, now()->subHours(5));
        $buatReservasi($pasienUtama, $jadwal['andi_dua_minggu_lalu'], 'Kontrol keluhan nyeri kepala dan kelelahan.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_SUDAH, now()->subDays(20));

        $buatReservasi($siti, $jadwal['sari_hari_ini'], 'Anak mengalami demam dan nafsu makan menurun.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_BELUM, now()->subHours(4));
        $buatReservasi($siti, $jadwal['andi_dua_hari'], 'Konsultasi keluhan batuk berdahak.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_BELUM, now()->subHours(8));
        $buatReservasi($maya, $jadwal['andi_dua_hari'], 'Pemeriksaan lanjutan keluhan tenggorokan.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_SUDAH, now()->subHours(7));
        $buatReservasi($siti, $jadwal['andi_dua_hari'], 'Reservasi contoh yang dibatalkan admin.', Reservasi::STATUS_DIBATALKAN, Reservasi::VERIFIKASI_BELUM, now()->subHours(6));
        $buatReservasi($siti, $jadwal['dewi_tiga_hari'], 'Pemeriksaan gigi dan konsultasi perawatan.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_SUDAH, now()->subDay());

        $buatReservasi($rina, $jadwal['andi_besok'], 'Konsultasi keluhan sakit kepala berulang.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_SUDAH, now()->subDay());
        $buatReservasi($rina, $jadwal['sari_dua_hari'], 'Konsultasi kesehatan anak dan jadwal imunisasi.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_BELUM, now()->subHours(10));
        $buatReservasi($rina, $jadwal['budi_seminggu_lalu'], 'Kontrol pemeriksaan tekanan darah.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_SUDAH, now()->subDays(10));

        $buatReservasi($ahmad, $jadwal['budi_hari_ini'], 'Konsultasi keluhan nyeri lambung.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_BELUM, now()->subHours(2));
        $buatReservasi($ahmad, $jadwal['andi_hari_ini'], 'Pemeriksaan kesehatan umum.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_SUDAH, now()->subHours(2));
        $buatReservasi($ahmad, $jadwal['budi_tiga_hari'], 'Konsultasi hasil pemeriksaan laboratorium.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_SUDAH, now()->subHours(9));
        $buatReservasi($ahmad, $jadwal['dewi_lima_hari'], 'Pemeriksaan gigi berlubang.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_BELUM, now()->subHours(11));

        $buatReservasi($maya, $jadwal['sari_besok'], 'Konsultasi keluhan alergi dan ruam kulit.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_BELUM, now()->subDay());
        $buatReservasi($maya, $jadwal['budi_dua_hari'], 'Konsultasi keluhan pusing dan mudah lelah.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_BELUM, now()->subHours(6));
        $buatReservasi($maya, $jadwal['andi_tiga_hari'], 'Pemeriksaan kesehatan sebelum aktivitas olahraga.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_BELUM, now()->subHours(12));
        $buatReservasi($maya, $jadwal['dewi_hari_ini'], 'Konsultasi perawatan gigi dan pembersihan karang.', Reservasi::STATUS_BERHASIL, Reservasi::VERIFIKASI_BELUM, now()->subHours(3));

        $this->command?->info('Seeder selesai. Akun demo: admin@kliniksehat.test / password, pasien@kliniksehat.test / password, dr.andi@kliniksehat.test / password.');
    }

    private function buatPasien(
        string $nama,
        string $email,
        string $telepon,
        string $nik,
        string $jenisKelamin,
        string $tanggalLahir,
        string $alamat
    ): Pasien {
        $user = User::create([
            'nama' => $nama,
            'email' => $email,
            'password' => 'password',
            'no_telepon' => $telepon,
            'hak_akses' => User::ROLE_PASIEN,
        ]);

        return Pasien::create([
            'id_pengguna' => $user->id,
            'nik' => $nik,
            'jenis_kelamin' => $jenisKelamin,
            'tanggal_lahir' => $tanggalLahir,
            'alamat' => $alamat,
        ]);
    }

    private function buatDokter(
        string $nama,
        string $email,
        string $telepon,
        string $spesialisasi,
        string $jenisKelamin,
        string $pengalaman,
        int $biaya,
        float $rating
    ): Dokter {
        $user = User::create([
            'nama' => $nama,
            'email' => $email,
            'password' => 'password',
            'no_telepon' => $telepon,
            'hak_akses' => User::ROLE_DOKTER,
        ]);

        return Dokter::create([
            'id_pengguna' => $user->id,
            'nama_dokter' => $nama,
            'jenis_kelamin' => $jenisKelamin,
            'no_telepon' => $telepon,
            'email' => $email,
            'spesialisasi' => $spesialisasi,
            'pengalaman' => $pengalaman,
            'biaya_konsultasi' => $biaya,
            'status_dokter' => Dokter::STATUS_AKTIF,
            'rating' => $rating,
        ]);
    }

    private function buatJadwal(
        Dokter $dokter,
        Carbon $tanggal,
        string $jamMulai,
        string $jamSelesai,
        int $kuota
    ): JadwalPraktik {
        return JadwalPraktik::create([
            'id_dokter' => $dokter->id_dokter,
            'tanggal_praktik' => $tanggal->toDateString(),
            'jam_mulai' => $jamMulai.':00',
            'jam_selesai' => $jamSelesai.':00',
            'kuota_antrean' => $kuota,
            'status' => JadwalPraktik::STATUS_AKTIF,
        ]);
    }
}
