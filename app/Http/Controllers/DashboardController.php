<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Sppd;

class DashboardController extends Controller
{
    // Menampilkan Isi dari template LTE
    public function index (){
        return view('Layouts.dashboard', [
            "tittle" => "Dashboard",
            "jumlah_pegawai" => Pegawai::count(),
            "total_sppd" => Sppd::count(),
            "total_anggaran" => Kegiatan::sum('jumlah'),
        ]);
    }
}
