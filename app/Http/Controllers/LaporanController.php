<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use Illuminate\Routing\Controller;

class LaporanController extends Controller
{
    public function laporan (){

        $laporan_sppd = Sppd::with('pengikuts')
        ->get();

        return view('layouts.laporan.index', [
            'laporan_sppd' => $laporan_sppd,
            'tittle' => 'Laporan SPPD'
        ]);
    }
}
