<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    // Menampilkan Isi dari template LTE
    public function index (){
        return view('Layouts.dashboard', [
            "tittle" => "Dashboard",
            "jumlah_pegawai" => Pegawai::count()
        ]);
    }
}
