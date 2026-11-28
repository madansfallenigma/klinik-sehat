<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\PreviewReservationRequest;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Notifications\ReservationCreated;
use App\Services\NotificationService;
use App\Services\ReservationService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class BookingController extends Controller
{
    public function create(Request $request, Dokter $dokter): View
    {
        $pasien = $request->user()->pasien()->first();

        abort_unless($pasien !== null, 403, 'Profil pasien tidak ditemukan.');
        abort_unless($dokter->status_dokter === Dokter::STATUS_AKTIF, 404);

        $jadwal = $dokter->jadwalPraktik()
            ->aktif()
            ->akanDatang()
            ->withCount('reservasiBerhasil')
            ->orderBy('tanggal_praktik')
            ->orderBy('jam_mulai')
            ->get()
            ->filter(fn ($item) => ! $item->is_lewat)
            ->values();

        $jadwalPerTanggal = $jadwal->groupBy(fn ($item) => $item->tanggal_praktik->toDateString());

        return view('pasien.booking.create', compact('dokter', 'pasien', 'jadwal', 'jadwalPerTanggal'));
    }

    public function preview(PreviewReservationRequest $request, ReservationService $reservationService): View|RedirectResponse
    {
        $pasien = $request->user()->pasien()->first();

        abort_unless($pasien !== null, 403, 'Profil pasien tidak ditemukan.');

        $jadwal = JadwalPraktik::query()->with('dokter')->findOrFail($request->integer('id_jadwal'));

        try {
            $reservationService->ensureAvailable($pasien, $jadwal);
        } catch (ValidationException $exception) {
            return redirect()
                ->route('pasien.reservasi.create', $jadwal->id_dokter)
                ->withErrors($exception->errors())
                ->withInput();
        }

        $dokter = $jadwal->dokter;
        $keluhan = (string) $request->input('keluhan');

        return view('pasien.booking.preview', compact('pasien', 'dokter', 'jadwal', 'keluhan'));
    }

    public function store(
        StoreReservationRequest $request,
        ReservationService $reservationService,
        NotificationService $notificationService
    ): RedirectResponse {
        $pasien = $request->user()->pasien()->first();

        abort_unless($pasien !== null, 403, 'Profil pasien tidak ditemukan.');

        $jadwal = JadwalPraktik::query()->with('dokter')->findOrFail($request->integer('id_jadwal'));

        try {
            $reservasi = $reservationService->create($pasien, $jadwal, (string) $request->input('keluhan'));
        } catch (ValidationException $exception) {
            return redirect()
                ->route('pasien.reservasi.create', $jadwal->id_dokter)
                ->withErrors($exception->errors())
                ->withInput();
        } catch (QueryException $exception) {
            report($exception);

            return redirect()
                ->route('pasien.reservasi.create', $jadwal->id_dokter)
                ->with('error', 'Reservasi gagal diproses karena terjadi bentrok data. Silakan coba lagi.')
                ->withInput();
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('pasien.reservasi.create', $jadwal->id_dokter)
                ->with('error', $exception->getMessage())
                ->withInput();
        }

        $notificationService->send($request->user(), new ReservationCreated($reservasi));

        return redirect()
            ->route('pasien.reservasi.berhasil', $reservasi)
            ->with('success', 'Reservasi berhasil dibuat.');
    }
}
