<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LaporanController extends Controller
{
    public function laporan (){
        $laporan_sppd = Sppd::with('pengikuts', 'diperintahs')
                            ->get();

        return view('layouts.laporan.index', [
            'laporan_sppd' => $laporan_sppd,
            'tittle' => 'Laporan SPPD'
        ]);
    }

    public function cari_laporan (Request $request){

        $tgl_awal = $request->tgl_awal;
        $tgl_akhir = $request->tgl_akhir;

        $laporan_bulan = Sppd::whereBetween('tgl_berangkat', [$tgl_awal, $tgl_akhir])->get();

        return view('layouts.laporan.index', [
            'laporan_sppd' => $laporan_bulan,
            'tittle' => 'Laporan SPPD'
        ]);
    }
}
