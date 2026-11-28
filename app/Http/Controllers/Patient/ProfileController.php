<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load('pasien');

        abort_unless($user->pasien !== null, 403, 'Profil pasien tidak ditemukan.');

        return view('pasien.profil.edit', compact('user'));
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $user->nama = $data['nama'];
        $user->email = $data['email'];
        $user->no_telepon = $data['no_telepon'];

        if ($request->filled('password')) {
            $user->password = $data['password'];
        }

        $user->save();

        if ($user->pasien) {
            $user->pasien->update(['alamat' => $data['alamat']]);
        }

        return redirect()
            ->route('pasien.profil.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
