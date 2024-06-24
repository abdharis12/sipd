<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\RincianBiaya;
use App\Models\Sppd;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // Menampilkan Isi dari template LTE
    public function index()
    {

        // mengambil data sppd berdasarkan bulan untuk grafik bar chart
        $data = Sppd::select('id', 'tgl_berangkat')
            ->get()
            ->groupBy(function ($data) {
                return Carbon::parse($data->tgl_berangkat)->format('M');
            });

        $bulan = [];
        $total_bulan = [];

        foreach ($data as $key => $value) {
            $bulan[] = $key;
            $total_bulan[] = count($value);
        }

        // mengambil data kegiatan untuk grafik pie chart
        $data = Kegiatan::select('nama_kegiatan', 'jumlah')->get();

        $kegiatan = [];
        $jumlah = [];

        foreach ($data as $item) {
            $kegiatan[] = $item->nama_kegiatan;
            $jumlah[] = $item->jumlah;
        }

        // menampilkan jumlah sppd

        return view('Layouts.dashboard', [
            "tittle" => "Dashboard",
            "jumlah_pegawai" => Pegawai::count(),
            "total_sppd" => Sppd::count(),
            "total_anggaran" => Kegiatan::sum('jumlah'),
            "total_perjalanan_dinas" => RincianBiaya::sum('total_uang_harian'),
            "kegiatan" => $kegiatan,
            "jumlah" => $jumlah,
            "bulan" => $bulan,
            "total_bulan" => $total_bulan,
        ]);
    }
}


//Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id
