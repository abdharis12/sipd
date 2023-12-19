<?php

namespace App\Http\Controllers;

use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UpdatePasswordController extends Controller
{
    public function edit(){
        return view('layouts.profile.changepass', [
            'tittle' => 'Ganti Password',
        ]);
    }

    public function update(Request $request){
        $request->validate([
            'current_password' => ['required', 'string', 'min:8'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (Hash::check($request->current_password, auth()->user()->password)) {
            auth()->user()->update([
                'password' => Hash::make($request->password)
            ]);

            return to_route('profile')->with('success', 'Password berhasil dirubah!');
        }
            throw ValidationException::withMessages([
                'current_password' => 'Password lama yang Anda masukkan tidak sesuai',
            ]);
    }
}
