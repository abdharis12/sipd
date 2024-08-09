<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Support\Facades\DB;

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

    public function cetak_spt(Sppd $sppd)
    {
        // Mengecek keamanan dan melakukan redirect ke halaman 404 jika id sppd tidak sama dengan sppd_id
        $_sppd = Sppd::find($sppd->id);
        if (!$_sppd || $sppd->id != $_sppd->id) {
            abort(404);
        }

        return view('layouts.cetak_sppd.surat_spt', [
            'tittle' => 'Cetak Surat Perintah Tugas',
            'sppds' => Sppd::with('dasar', 'pengikuts', 'diperintahs')
                ->where('id', $sppd->id)
                ->first(),

            'kabans' => Sppd::with('memerintahPegawai')->find($sppd->id)
        ]);
    }

    public function cetak_sppd($id)
    {
        $sppd = Sppd::find($id);
        if (!$sppd || $sppd->id != $id) {
            abort(404);
        }

        return view('layouts.cetak_sppd.surat_sppd', [
            'tittle' => 'Cetak Surat Perintah Perjalanan Dinas',
            'sppds' => Sppd::with('dasar', 'pengikuts', 'diperintahs')
                ->where('id', $id)
                ->first(),

            'kabans' => Sppd::with('memerintahPegawai')->find($id)
        ]);
    }

    public function cetak_lampiran($id)
    {
        // mengambil data sppd berdasarkan id dan melakukan pengecekan id jika tdk ditemukan redirect ke 404
        $sppd = Sppd::find($id);
        if (!$sppd || $sppd->id != $id) {
            abort(404);
        }

        return view('layouts.cetak_sppd.cetak_lampiran', [
            'tittle' => 'Cetak Lampiran',
            'sppds' => Sppd::with('dasar', 'pengikuts', 'diperintahs')
                ->where('id', $id)
                ->first(),

            'kabans' => Sppd::with('memerintahPegawai')->find($id)
        ]);
    }

    public function cetak_rincian($id)
    {
        $sppd = Sppd::find($id);
        if (!$sppd || $sppd->id != $id) {
            abort(404);
        }

        return view('layouts.cetak_sppd.cetak_rincian', [
            'tittle' => 'Cetak Rincian',
            'sppds' => Sppd::with('rincian.inaps', 'bbm')->where('id', $id)->first(),
            'kabans' => Sppd::with('memerintahPegawai')->find($id),
            'bendahara' => Pegawai::where('jab_nama_jabatan', 'Bendahara')->get(),
            'verifikator' => Pegawai::where('jab_nama_jabatan', 'Analis Keuangan Pusat dan Daeerah')->get(),
        ]);
    }

    public function cetak_rincianprov($id)
    {
        $sppd = Sppd::find($id);
        if (!$sppd || $sppd->id != $id) {
            abort(404);
        }

        return view('layouts.cetak_sppd.cetak_rincianprov', [
            'tittle' => 'Cetak Rincian Provinsi',
            'sppds' => Sppd::with('rincianProv.inaps', 'bbm', 'rincianProv.transport')->where('id', $id)->first(),
            'kabans' => Sppd::with('memerintahPegawai')->find($id),
            'bendahara' => Pegawai::where('jab_nama_jabatan', 'Bendahara')->get(),
            'verifikator' => Pegawai::where('jab_nama_jabatan', 'Analis Keuangan Pusat dan Daeerah')->get()
        ]);
    }
}
