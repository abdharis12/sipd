<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use App\Models\Pegawai;
use App\Http\Controllers\Controller;

class CetaksppdController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // menampilkan semua data
        return view('layouts.cetak_sppd.index', [
            'tittle' => 'Cetak Surat Perintah Perjalanan Dinas',
            'sppds' => Sppd::get()
            ]);
    }

    public function cetak_spt($id)
    {
        // Mengecek keamanan dan melakukan redirect ke halaman 404 jika id sppd tidak sama dengan sppd_id
        $sppd = Sppd::find($id);
        if (!$sppd || $sppd->id != $id) {
            abort(404);
        }

        return view('layouts.cetak_sppd.surat_spt',[
            'tittle' => 'Cetak Surat Perintah Tugas',
            'sppds' => Sppd::with('dasar', 'pengikuts')
                            ->where('id', $id)
                            ->first(),

            'pegawais' => Sppd::with('diperintahPegawai')->first(),
            'kabans' => Sppd::with('memerintahPegawai')->first()
        ]);
    }

    public function cetak_sppd($id)
    {
        $sppd = Sppd::find($id);
        if (!$sppd || $sppd->id != $id) {
            abort(404);
        }

        return view('layouts.cetak_sppd.surat_sppd',[
            'tittle' => 'Cetak Surat Perintah Perjalanan Dinas',
            'sppds' => Sppd::with('dasar', 'pengikuts')
                            ->where('id', $id)
                            ->first(),

            'pegawais' => Sppd::with('diperintahPegawai')->first(),
            'kabans' => Sppd::with('memerintahPegawai')->first()
        ]);
    }

    public function cetak_lampiran($id)
    {
        // mengambil data sppd berdasarkan id dan melakukan pengecekan id jika tdk ditemukan redirect ke 404
        $sppd = Sppd::find($id);
        if (!$sppd || $sppd->id != $id) {
            abort(404);
        }

        return view('layouts.cetak_sppd.cetak_lampiran',[
            'tittle' => 'Cetak Lampiran',
            'sppds' => Sppd::with('dasar', 'pengikuts')
                            ->where('id', $id)
                            ->first(),

            'pegawais' => Sppd::with('diperintahPegawai')->first(),
            'kabans' => Sppd::with('memerintahPegawai')->first()
        ]);
    }
}
