<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    //
    public function edit()
    {
        return view('layouts.profile.profile', [
            'tittle' => 'Biodata Pengguna',
        ]);
    }

    public function update(Request $request)
    {

        // Validasi data yang dikirimkan
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:191'],
            'email' => ['required', 'email', 'string', 'min:3', 'max:191'],
            'avatar' => ['nullable', 'image', 'max:3048'], // nullable agar avatar tidak wajib diunggah
        ]);

        if ($request->hasFile('avatar')) {
            // Jika user sudah memiliki avatar, hapus avatar lama
            if ($request->user()->avatar) {
                Storage::delete($request->user()->avatar);
            }

            // Simpan file avatar baru
            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('avatars', $filename, 'public');
            $validatedData['avatar'] = $path;
        }

        // Update data user
        auth()->user()->update($validatedData);


        // Redirect ke route profil dengan pesan sukses
        return redirect()->route('profile')->with('success', 'Data Profil berhasil dirubah!');
    }

    public function destroy(Request $request)
    {
        $user = User::findOrFail($request->user()->id);

        // Hapus file avatar dari storage jika ada
        if ($request->user()->avatar && Storage::exists($request->user()->avatar)) {
            Storage::delete($request->user()->avatar);
        }

        // Hapus pengguna dari database
        $user->delete();

        // Redirect atau respons dengan pesan sukses
        return redirect()->route('login')->with('success', 'Pengguna berhasil dihapus.');
    }
}
