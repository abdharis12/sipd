<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

class ProfileController extends Controller
{
    //
    public function edit(){
        return view('layouts.profile.profile', [
            'tittle' => 'Biodata Pegawai',
        ]);
    }

    public function update(Request $request){
          //menambah dan inisialisasi data ke dalam tabel
          $validatedData = $request->validate([
            'name' => ['string', 'min:3', 'max:191', 'required'],
            'email' => ['email', 'string', 'min:3', 'max:191', 'required']
        ]);

        // Menambah dan inisialisasi data ke dalam tabel
        auth()->user()->update($validatedData);

        // menampilkan pesan atau alert
        return to_route('profile')->with('success', 'Data Profil berhasil dirubah!');
    }
}
