<?php

namespace App\Services;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ReservationService
{
    public function ensureAvailable(Pasien $pasien, JadwalPraktik $jadwal, ?int $kecualiReservasiId = null): void
    {
        $jadwal->loadMissing('dokter');

        if (! $jadwal->dokter || $jadwal->dokter->status_dokter !== Dokter::STATUS_AKTIF) {
            $this->fail('Dokter ini sedang tidak aktif dan tidak dapat menerima reservasi.');
        }

        if ($jadwal->status !== JadwalPraktik::STATUS_AKTIF) {
            $this->fail('Jadwal praktik ini sedang tidak aktif.');
        }

        if ($jadwal->is_lewat) {
            $this->fail('Jadwal praktik ini sudah lewat. Silakan pilih jadwal lain.');
        }

        $terisiQuery = $jadwal->reservasiBerhasil();

        if ($kecualiReservasiId) {
            $terisiQuery->where('id_reservasi', '!=', $kecualiReservasiId);
        }

        if ($terisiQuery->count() >= $jadwal->kuota_antrean) {
            $this->fail('Kuota jadwal ini sudah penuh. Silakan pilih jadwal lain.');
        }

        $sudahAdaQuery = Reservasi::query()
            ->where('id_pasien', $pasien->id_pasien)
            ->where('id_jadwal', $jadwal->id_jadwal)
            ->where('status_reservasi', Reservasi::STATUS_BERHASIL);

        if ($kecualiReservasiId) {
            $sudahAdaQuery->where('id_reservasi', '!=', $kecualiReservasiId);
        }

        if ($sudahAdaQuery->exists()) {
            $this->fail('Anda sudah memiliki reservasi aktif pada jadwal ini.');
        }
    }

    public function create(Pasien $pasien, JadwalPraktik $jadwal, string $keluhan): Reservasi
    {
        for ($percobaan = 1; $percobaan <= 5; $percobaan++) {
            try {
                return DB::transaction(function () use ($pasien, $jadwal, $keluhan): Reservasi {
                    $jadwal = JadwalPraktik::query()
                        ->with('dokter')
                        ->lockForUpdate()
                        ->findOrFail($jadwal->id_jadwal);

                    $this->ensureAvailable($pasien, $jadwal);

                    $sekarang = now();
                    $noReservasi = $this->nextReservationNumber($sekarang);
                    $noAntrean = $this->nextQueueNumber(
                        $jadwal->id_dokter,
                        $jadwal->tanggal_praktik->toDateString()
                    );

                    return Reservasi::create([
                        'no_reservasi' => $noReservasi,
                        'id_pasien' => $pasien->id_pasien,
                        'id_dokter' => $jadwal->id_dokter,
                        'id_jadwal' => $jadwal->id_jadwal,
                        'tanggal_reservasi' => $sekarang,
                        'tanggal_konsultasi' => $jadwal->tanggal_praktik->toDateString(),
                        'keluhan' => trim($keluhan),
                        'no_antrean' => $noAntrean,
                        'status_reservasi' => Reservasi::STATUS_BERHASIL,
                        'status_verifikasi' => Reservasi::VERIFIKASI_BELUM,
                        'status_konsultasi' => Reservasi::KONSULTASI_MENUNGGU,
                    ]);
                });
            } catch (QueryException $exception) {
                if (! $this->isUniqueViolation($exception) || $percobaan === 5) {
                    throw $exception;
                }

                usleep(50_000 * $percobaan);
            }
        }

        throw new RuntimeException('Reservasi gagal dibuat karena bentrok nomor. Silakan coba lagi.');
    }

    public function cancelByPatient(Reservasi $reservasi): Reservasi
    {
        return DB::transaction(function () use ($reservasi): Reservasi {
            $terkunci = Reservasi::query()->lockForUpdate()->findOrFail($reservasi->id_reservasi);

            $this->ensurePatientCanModify($terkunci);

            $terkunci->update(['status_reservasi' => Reservasi::STATUS_DIBATALKAN]);

            app(AuditService::class)->log(
                'reservation.cancelled_by_patient',
                'Pasien membatalkan reservasi '.$terkunci->no_reservasi.'.',
                $terkunci,
                ['status_reservasi' => Reservasi::STATUS_BERHASIL->value],
                ['status_reservasi' => Reservasi::STATUS_DIBATALKAN->value],
            );

            return $terkunci;
        });
    }

    public function reschedule(Reservasi $reservasi, JadwalPraktik $jadwalBaru): Reservasi
    {
        for ($percobaan = 1; $percobaan <= 5; $percobaan++) {
            try {
                return DB::transaction(function () use ($reservasi, $jadwalBaru): Reservasi {
                    $terkunci = Reservasi::query()->lockForUpdate()->findOrFail($reservasi->id_reservasi);

                    $this->ensurePatientCanModify($terkunci);

                    if ($terkunci->pembayaran && $terkunci->pembayaran->status_pembayaran !== Pembayaran::STATUS_PENDING) {
                        $this->fail('Jadwal hanya dapat diubah sebelum bukti pembayaran diunggah. Hubungi admin klinik.');
                    }

                    $jadwal = JadwalPraktik::query()
                        ->with('dokter')
                        ->lockForUpdate()
                        ->findOrFail($jadwalBaru->id_jadwal);

                    if ($jadwal->id_dokter !== $terkunci->id_dokter) {
                        $this->fail('Jadwal baru harus pada dokter yang sama.');
                    }

                    if ($jadwal->id_jadwal === $terkunci->id_jadwal) {
                        $this->fail('Pilih jadwal yang berbeda dari jadwal saat ini.');
                    }

                    $this->ensureAvailable($terkunci->pasien, $jadwal, $terkunci->id_reservasi);

                    $noAntrean = $this->nextQueueNumber(
                        $jadwal->id_dokter,
                        $jadwal->tanggal_praktik->toDateString()
                    );

                    $nilaiLama = [
                        'id_jadwal' => $terkunci->id_jadwal,
                        'tanggal_konsultasi' => $terkunci->tanggal_konsultasi?->toDateString(),
                        'no_antrean' => $terkunci->no_antrean,
                    ];

                    $terkunci->update([
                        'id_jadwal' => $jadwal->id_jadwal,
                        'tanggal_konsultasi' => $jadwal->tanggal_praktik->toDateString(),
                        'no_antrean' => $noAntrean,
                    ]);

                    app(AuditService::class)->log(
                        'reservation.rescheduled',
                        'Pasien mengubah jadwal reservasi '.$terkunci->no_reservasi.'.',
                        $terkunci,
                        $nilaiLama,
                        [
                            'id_jadwal' => $jadwal->id_jadwal,
                            'tanggal_konsultasi' => $jadwal->tanggal_praktik->toDateString(),
                            'no_antrean' => $noAntrean,
                        ],
                    );

                    return $terkunci;
                });
            } catch (QueryException $exception) {
                if (! $this->isUniqueViolation($exception) || $percobaan === 5) {
                    throw $exception;
                }

                usleep(50_000 * $percobaan);
            }
        }

        throw new RuntimeException('Jadwal gagal diubah karena bentrok nomor antrean. Silakan coba lagi.');
    }

    public function nextReservationNumber(Carbon $waktu): string
    {
        $prefix = 'RSV-'.$waktu->format('Ymd').'-';

        $terakhir = Reservasi::query()
            ->where('no_reservasi', 'like', $prefix.'%')
            ->orderByDesc('no_reservasi')
            ->lockForUpdate()
            ->value('no_reservasi');

        $urutan = $terakhir ? ((int) substr((string) $terakhir, -4)) + 1 : 1;

        return $prefix.str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
    }

    public function nextQueueNumber(int $idDokter, string $tanggalKonsultasi): int
    {
        $terakhir = Reservasi::query()
            ->where('id_dokter', $idDokter)
            ->whereDate('tanggal_konsultasi', $tanggalKonsultasi)
            ->lockForUpdate()
            ->max('no_antrean');

        return ((int) $terakhir) + 1;
    }

    public function issueNumbersIfMissing(Reservasi $reservasi): void
    {
        if ($reservasi->no_reservasi && $reservasi->no_antrean) {
            return;
        }

        for ($percobaan = 1; $percobaan <= 5; $percobaan++) {
            try {
                DB::transaction(function () use ($reservasi): void {
                    $terkunci = Reservasi::query()
                        ->lockForUpdate()
                        ->findOrFail($reservasi->id_reservasi);

                    if ($terkunci->no_reservasi && $terkunci->no_antrean) {
                        return;
                    }

                    $pembaruan = [];

                    if (! $terkunci->no_reservasi) {
                        $pembaruan['no_reservasi'] = $this->nextReservationNumber(now());
                    }

                    if (! $terkunci->no_antrean) {
                        $tanggalKonsultasi = $terkunci->tanggal_konsultasi?->toDateString();

                        if (! $tanggalKonsultasi) {
                            throw new RuntimeException('Tanggal konsultasi tidak ditemukan, nomor antrean tidak dapat diterbitkan.');
                        }

                        $pembaruan['no_antrean'] = $this->nextQueueNumber((int) $terkunci->id_dokter, $tanggalKonsultasi);
                    }

                    $terkunci->update($pembaruan);
                });

                $reservasi->refresh();

                return;
            } catch (QueryException $exception) {
                if (! $this->isUniqueViolation($exception) || $percobaan === 5) {
                    throw $exception;
                }

                usleep(50_000 * $percobaan);
            }
        }

        throw new RuntimeException('Nomor reservasi atau antrean gagal diterbitkan karena bentrok data.');
    }

    /**
     * Batalkan reservasi yang pembayarannya belum diselesaikan melewati batas waktu.
     *
     * @return Collection<int, Reservasi>
     */
    public function expireUnpaidReservations(int $hours): Collection
    {
        $batas = now()->subHours(max(1, $hours));

        $kandidat = Reservasi::query()
            ->berhasil()
            ->where('status_verifikasi', Reservasi::VERIFIKASI_BELUM)
            ->where(function (Builder $query) use ($batas): void {
                $query->where(function (Builder $query) use ($batas): void {
                    $query->where('tanggal_reservasi', '<=', $batas)
                        ->where(function (Builder $query): void {
                            $query->whereDoesntHave('pembayaran')
                                ->orWhereHas('pembayaran', fn (Builder $pembayaran) => $pembayaran
                                    ->where('status_pembayaran', Pembayaran::STATUS_PENDING));
                        });
                })->orWhereHas('pembayaran', function (Builder $pembayaran) use ($batas): void {
                    $pembayaran->where('status_pembayaran', Pembayaran::STATUS_DITOLAK)
                        ->where('waktu_verifikasi', '<=', $batas);
                });
            })
            ->with(['pasien.user', 'dokter', 'jadwal'])
            ->get();

        $dibatalkan = collect();

        foreach ($kandidat as $reservasi) {
            $hasil = DB::transaction(function () use ($reservasi): ?Reservasi {
                $terkunci = Reservasi::query()->lockForUpdate()->find($reservasi->id_reservasi);

                if (! $terkunci || $terkunci->status_reservasi !== Reservasi::STATUS_BERHASIL) {
                    return null;
                }

                $terkunci->update(['status_reservasi' => Reservasi::STATUS_DIBATALKAN]);
                $terkunci->setRelation('pasien', $reservasi->pasien);
                $terkunci->setRelation('dokter', $reservasi->dokter);
                $terkunci->setRelation('jadwal', $reservasi->jadwal);

                return $terkunci;
            });

            if ($hasil) {
                $dibatalkan->push($hasil);
            }
        }

        return $dibatalkan;
    }

    public function isUniqueViolation(QueryException $exception): bool
    {
        $sqlState = $exception->errorInfo[0] ?? (string) $exception->getCode();
        $driverCode = $exception->errorInfo[1] ?? null;

        return $sqlState === '23000'
            && ($driverCode === 1062 || $driverCode === 19 || str_contains(strtolower($exception->getMessage()), 'unique'));
    }

    private function ensurePatientCanModify(Reservasi $reservasi): void
    {
        if ($reservasi->status_reservasi !== Reservasi::STATUS_BERHASIL) {
            $this->fail('Reservasi ini sudah dibatalkan dan tidak dapat diubah.', 'reservasi');
        }

        $reservasi->loadMissing(['jadwal', 'pembayaran']);

        if ($reservasi->jadwal?->is_lewat) {
            $this->fail('Jadwal konsultasi sudah lewat sehingga reservasi tidak dapat diubah.', 'reservasi');
        }

        if ($reservasi->pembayaran?->status_pembayaran === Pembayaran::STATUS_TERVERIFIKASI) {
            $this->fail('Reservasi dengan pembayaran terverifikasi tidak dapat diubah sendiri. Hubungi admin klinik.', 'reservasi');
        }
    }

    private function fail(string $message, string $field = 'id_jadwal'): never
    {
        throw ValidationException::withMessages([
            $field => $message,
        ]);
    }
}
