<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Models\Dokter;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    public function index(Request $request): View
    {
        $pencarian = trim((string) $request->query('q', ''));

        $dokter = Dokter::query()
            ->with('user')
            ->withCount(['jadwalPraktik', 'reservasi'])
            ->when($pencarian !== '', function (Builder $query) use ($pencarian): void {
                $query->where(function (Builder $query) use ($pencarian): void {
                    $query->where('nama_dokter', 'like', '%'.$pencarian.'%')
                        ->orWhere('spesialisasi', 'like', '%'.$pencarian.'%')
                        ->orWhere('email', 'like', '%'.$pencarian.'%');
                });
            })
            ->orderBy('nama_dokter')
            ->paginate(10)
            ->withQueryString();

        return view('admin.dokter.index', compact('dokter', 'pencarian'));
    }

    public function create(): View
    {
        return view('admin.dokter.create');
    }

    public function store(StoreDoctorRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $foto = $request->file('foto')?->store('dokter', 'public');

        $dokter = DB::transaction(function () use ($data, $foto): Dokter {
            $user = User::create([
                'nama' => $data['nama_dokter'],
                'email' => $data['email'],
                'password' => $data['password'],
                'no_telepon' => $data['no_telepon'],
                'hak_akses' => User::ROLE_DOKTER,
            ]);

            return Dokter::create([
                'id_pengguna' => $user->id,
                'nama_dokter' => $data['nama_dokter'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'no_telepon' => $data['no_telepon'],
                'email' => $data['email'],
                'spesialisasi' => $data['spesialisasi'],
                'pengalaman' => $data['pengalaman'],
                'biaya_konsultasi' => $data['biaya_konsultasi'],
                'status_dokter' => $data['status_dokter'],
                'rating' => $data['rating'] ?? null,
                'foto' => $foto,
            ]);
        });

        app(AuditService::class)->log('doctor.created', 'Admin menambahkan dokter '.$dokter->nama_dokter.'.', $dokter);

        return redirect()
            ->route('admin.dokter.index')
            ->with('success', 'Data dokter dan akun login berhasil ditambahkan.');
    }

    public function edit(Dokter $dokter): View
    {
        $dokter->load('user');

        return view('admin.dokter.edit', compact('dokter'));
    }

    public function update(UpdateDoctorRequest $request, Dokter $dokter): RedirectResponse
    {
        $data = $request->validated();
        $dokter->load('user');

        if (! $dokter->user && blank($data['password'] ?? null)) {
            return back()
                ->withErrors(['password' => 'Password wajib diisi untuk membuat akun login dokter.'])
                ->withInput();
        }

        $fotoBaru = $request->file('foto')?->store('dokter', 'public');
        $fotoLama = $dokter->foto;

        DB::transaction(function () use ($data, $dokter, $fotoBaru): void {
            if ($dokter->user) {
                $dokter->user->nama = $data['nama_dokter'];
                $dokter->user->email = $data['email'];
                $dokter->user->no_telepon = $data['no_telepon'];

                if (! blank($data['password'] ?? null)) {
                    $dokter->user->password = $data['password'];
                }

                $dokter->user->save();
            } else {
                $user = User::create([
                    'nama' => $data['nama_dokter'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'no_telepon' => $data['no_telepon'],
                    'hak_akses' => User::ROLE_DOKTER,
                ]);

                $dokter->id_pengguna = $user->id;
            }

            $dokter->fill([
                'nama_dokter' => $data['nama_dokter'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'no_telepon' => $data['no_telepon'],
                'email' => $data['email'],
                'spesialisasi' => $data['spesialisasi'],
                'pengalaman' => $data['pengalaman'],
                'biaya_konsultasi' => $data['biaya_konsultasi'],
                'status_dokter' => $data['status_dokter'],
                'rating' => $data['rating'] ?? null,
            ]);

            if ($fotoBaru) {
                $dokter->foto = $fotoBaru;
            }

            $dokter->save();
        });

        if ($fotoBaru && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        app(AuditService::class)->log('doctor.updated', 'Admin memperbarui data dokter '.$dokter->nama_dokter.'.', $dokter);

        return redirect()
            ->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter): RedirectResponse
    {
        if ($dokter->jadwalPraktik()->exists() || $dokter->reservasi()->exists()) {
            return redirect()
                ->route('admin.dokter.index')
                ->with('error', 'Dokter tidak dapat dihapus karena masih memiliki jadwal atau reservasi. Ubah status dokter menjadi Tidak Aktif.');
        }

        $foto = $dokter->foto;
        $user = $dokter->user;

        app(AuditService::class)->log('doctor.deleted', 'Admin menghapus dokter '.$dokter->nama_dokter.'.', $dokter);

        DB::transaction(function () use ($dokter, $user): void {
            $dokter->delete();
            $user?->delete();
        });

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}
