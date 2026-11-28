<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\RescheduleReservationRequest;
use App\Models\JadwalPraktik;
use App\Models\Reservasi;
use App\Notifications\ReservationCancelled;
use App\Notifications\ReservationRescheduled;
use App\Services\NotificationService;
use App\Services\ReservationService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $pasien = $request->user()->pasien()->first();

        abort_unless($pasien !== null, 403, 'Profil pasien tidak ditemukan.');

        $status = (string) $request->query('status', '');

        $reservasi = $pasien->reservasi()
            ->with(['dokter', 'jadwal', 'pembayaran'])
            ->when($status !== '', fn ($query) => $query->where('status_reservasi', $status))
            ->orderByDesc('tanggal_reservasi')
            ->paginate(8)
            ->withQueryString();

        return view('pasien.reservasi.index', compact('pasien', 'reservasi', 'status'));
    }

    public function show(Request $request, Reservasi $reservasi): View
    {
        Gate::authorize('view', $reservasi);

        $reservasi->load(['pasien.user', 'dokter', 'jadwal', 'pembayaran']);

        return view('pasien.reservasi.show', compact('reservasi'));
    }

    public function success(Request $request, Reservasi $reservasi): View
    {
        Gate::authorize('view', $reservasi);

        $reservasi->load(['pasien.user', 'dokter', 'jadwal', 'pembayaran']);

        return view('pasien.reservasi.berhasil', compact('reservasi'));
    }

    public function cancel(
        Reservasi $reservasi,
        ReservationService $reservationService,
        NotificationService $notificationService
    ): RedirectResponse {
        Gate::authorize('cancel', $reservasi);

        try {
            $reservasi = $reservationService->cancelByPatient($reservasi);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors());
        }

        $reservasi->loadMissing('pasien.user');

        $notificationService->send(
            $reservasi->pasien?->user,
            new ReservationCancelled($reservasi, 'Reservasi dibatalkan oleh pasien.')
        );

        return redirect()
            ->route('pasien.reservasi.show', $reservasi)
            ->with('success', 'Reservasi berhasil dibatalkan.');
    }

    public function rescheduleForm(Reservasi $reservasi): View
    {
        Gate::authorize('reschedule', $reservasi);

        $reservasi->load(['dokter', 'jadwal', 'pembayaran']);

        $jadwal = JadwalPraktik::query()
            ->with('dokter')
            ->where('id_dokter', $reservasi->id_dokter)
            ->where('id_jadwal', '!=', $reservasi->id_jadwal)
            ->aktif()
            ->akanDatang()
            ->orderBy('tanggal_praktik')
            ->orderBy('jam_mulai')
            ->get()
            ->filter(fn (JadwalPraktik $item): bool => $item->is_bisa_dipesan)
            ->values();

        return view('pasien.reservasi.reschedule', compact('reservasi', 'jadwal'));
    }

    public function reschedule(
        RescheduleReservationRequest $request,
        Reservasi $reservasi,
        ReservationService $reservationService,
        NotificationService $notificationService
    ): RedirectResponse {
        Gate::authorize('reschedule', $reservasi);

        $jadwalLama = $reservasi->jadwal;
        $jadwalBaru = JadwalPraktik::query()->with('dokter')->findOrFail($request->integer('id_jadwal'));

        try {
            $reservasi = $reservationService->reschedule($reservasi, $jadwalBaru);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors())->withInput();
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->with('error', 'Jadwal gagal diubah karena bentrok data. Silakan coba lagi.')
                ->withInput();
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage())->withInput();
        }

        $reservasi->loadMissing(['pasien.user', 'dokter', 'jadwal']);

        $notificationService->send(
            $reservasi->pasien?->user,
            new ReservationRescheduled($reservasi, $jadwalLama)
        );

        return redirect()
            ->route('pasien.reservasi.show', $reservasi)
            ->with('success', 'Jadwal konsultasi berhasil diubah.');
    }
}
