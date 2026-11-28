<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreScheduleRequest;
use App\Http\Requests\UpdateScheduleRequest;
use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Services\AuditService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $idDokter = $request->query('id_dokter');
        $tanggal = $request->query('tanggal');
        $status = $request->query('status');

        $jadwal = JadwalPraktik::query()
            ->with('dokter')
            ->withCount('reservasiBerhasil')
            ->when($idDokter, fn (Builder $query) => $query->where('id_dokter', $idDokter))
            ->when($tanggal, fn (Builder $query) => $query->whereDate('tanggal_praktik', $tanggal))
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->orderByDesc('tanggal_praktik')
            ->orderByDesc('jam_mulai')
            ->paginate(12)
            ->withQueryString();

        $daftarDokter = Dokter::query()->orderBy('nama_dokter')->get();

        return view('admin.jadwal.index', compact('jadwal', 'daftarDokter', 'idDokter', 'tanggal', 'status'));
    }

    public function create(): View
    {
        $daftarDokter = Dokter::query()->aktif()->orderBy('nama_dokter')->get();

        return view('admin.jadwal.create', compact('daftarDokter'));
    }

    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($this->hasOverlap(
            (int) $data['id_dokter'],
            $data['tanggal_praktik'],
            $data['jam_mulai'],
            $data['jam_selesai']
        )) {
            return back()
                ->withErrors(['jam_mulai' => 'Jadwal bentrok dengan jadwal dokter lain pada tanggal dan jam yang sama.'])
                ->withInput();
        }

        $jadwal = JadwalPraktik::create($data);

        app(AuditService::class)->log('schedule.created', 'Admin menambahkan jadwal praktik #'.$jadwal->id_jadwal.'.', $jadwal);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal praktik berhasil ditambahkan.');
    }

    public function edit(JadwalPraktik $jadwal): View
    {
        $jadwal->load('dokter')->loadCount('reservasiBerhasil');

        $daftarDokter = Dokter::query()
            ->where('status_dokter', Dokter::STATUS_AKTIF)
            ->orWhere('id_dokter', $jadwal->id_dokter)
            ->orderBy('nama_dokter')
            ->get();

        return view('admin.jadwal.edit', compact('jadwal', 'daftarDokter'));
    }

    public function update(UpdateScheduleRequest $request, JadwalPraktik $jadwal): RedirectResponse
    {
        $data = $request->validated();

        $jumlahReservasi = $jadwal->reservasi()->count();
        $jumlahAktif = $jadwal->reservasiBerhasil()->count();

        $jadwalBerubah = (int) $data['id_dokter'] !== (int) $jadwal->id_dokter
            || $data['tanggal_praktik'] !== $jadwal->tanggal_praktik->toDateString()
            || $data['jam_mulai'] !== Carbon::parse($jadwal->jam_mulai)->format('H:i')
            || $data['jam_selesai'] !== Carbon::parse($jadwal->jam_selesai)->format('H:i');

        if ($jumlahReservasi > 0 && $jadwalBerubah) {
            return back()
                ->withErrors(['jam_mulai' => 'Jadwal ini sudah memiliki reservasi. Dokter, tanggal, dan jam tidak dapat diubah.'])
                ->withInput();
        }

        if ((int) $data['kuota_antrean'] < $jumlahAktif) {
            return back()
                ->withErrors(['kuota_antrean' => "Kuota tidak boleh kurang dari jumlah reservasi aktif ({$jumlahAktif})."])
                ->withInput();
        }

        if ($this->hasOverlap(
            (int) $data['id_dokter'],
            $data['tanggal_praktik'],
            $data['jam_mulai'],
            $data['jam_selesai'],
            (int) $jadwal->id_jadwal
        )) {
            return back()
                ->withErrors(['jam_mulai' => 'Jadwal bentrok dengan jadwal dokter lain pada tanggal dan jam yang sama.'])
                ->withInput();
        }

        $jadwal->update($data);

        app(AuditService::class)->log('schedule.updated', 'Admin memperbarui jadwal praktik #'.$jadwal->id_jadwal.'.', $jadwal);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal praktik berhasil diperbarui.');
    }

    public function destroy(JadwalPraktik $jadwal): RedirectResponse
    {
        if ($jadwal->reservasi()->exists()) {
            return redirect()
                ->route('admin.jadwal.index')
                ->with('error', 'Jadwal tidak dapat dihapus karena sudah memiliki reservasi.');
        }

        app(AuditService::class)->log('schedule.deleted', 'Admin menghapus jadwal praktik #'.$jadwal->id_jadwal.'.', $jadwal);

        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal praktik berhasil dihapus.');
    }

    private function hasOverlap(
        int $idDokter,
        string $tanggal,
        string $jamMulai,
        string $jamSelesai,
        ?int $abaikanId = null
    ): bool {
        $mulai = Carbon::parse($jamMulai)->format('H:i:s');
        $selesai = Carbon::parse($jamSelesai)->format('H:i:s');

        return JadwalPraktik::query()
            ->where('id_dokter', $idDokter)
            ->whereDate('tanggal_praktik', $tanggal)
            ->when($abaikanId, fn (Builder $query) => $query->where('id_jadwal', '!=', $abaikanId))
            ->where('jam_mulai', '<', $selesai)
            ->where('jam_selesai', '>', $mulai)
            ->exists();
    }
}
