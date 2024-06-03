<?php

namespace App\Http\Controllers;

use App\Models\AcuanBiaya;
use App\Models\Golongan;
use App\Models\Pegawai;
use App\Models\RincianBiaya;
use App\Models\Sppd;
use Illuminate\Http\Request;

class RincianBiayaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Sppd $sppd)
    {
        // return dd(Sppd::with(['rincian', 'pengikuts:id,sppd_id,nama_pengikut', 'diperintahs:id,sppd_id,nama_diperintah'])
        //     ->where('id', $sppd->id)
        //     ->select('id', 'full_no_sppd', 'no_sppd', 'tingkat_perjalanan_dinas')
        //     ->get());
        // return dd(Sppd::with('rincian')->where('id', $sppd->id)->select('id', 'full_no_sppd', 'no_sppd', 'tingkat_perjalanan_dinas')->get());
        // return dd(RincianBiaya::with('sppd:id,full_no_sppd,no_sppd,tingkat_perjalanan_dinas')->where('sppd_id', $sppd->id)->get());

        return view('layouts.rincian_biaya', [
            'tittle' => 'Rincian Biaya Perjalan Dinas',
            'rincian' => RincianBiaya::with(['sppd:id,full_no_sppd,no_sppd,tingkat_perjalanan_dinas'])
                ->where('sppd_id', $sppd->id)
                ->get(),
            'sppd' => $sppd
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Sppd $sppd)
    {
        return view('layouts.rincian.create', [
            'tittle' => 'Tambah Data Rincian Biaya Perjalan Dinas',
            'sppd' => $sppd,
            'acuan_biaya' => AcuanBiaya::all(),
            'pegawai' => Pegawai::all(),
            'golongan' => Golongan::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Sppd $sppd)
    {
        //menambah dan inisialisasi data ke dalam tabel
        $validatedData = $request->validate([
            'acuan_gol_pd' => 'required',
            'biaya_inap' => 'required',
            'uang_harian' => 'required',
            'hari' => 'required',
            'persen' => 'required',
            'jumlah' => 'nullable',
            'biaya_kendaraan' => 'nullable',
            'nama_yang_berpergian' => 'required',
            'pangkat_yang_berpergian' => 'required',
            'nama_menyetujui' => 'required',
            'nama_menerima' => 'required',
            'nama_bendahara' => 'required',
            'nama_verifikator' => 'required',
        ]);

        RincianBiaya::create($validatedData + ['sppd_id' => $sppd->id]);

        return to_route('sppd.rincian_biaya.index', $sppd)->with('success', 'Data Rincian Biaya Perjalanan Dinas berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\RincianBiaya  $rincianBiaya
     * @return \Illuminate\Http\Response
     */
    public function show(RincianBiaya $rincianBiaya)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\RincianBiaya  $rincianBiaya
     * @return \Illuminate\Http\Response
     */
    public function edit(RincianBiaya $rincianBiaya)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\RincianBiaya  $rincianBiaya
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, RincianBiaya $rincianBiaya)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\RincianBiaya  $rincianBiaya
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sppd $sppd, RincianBiaya $rincianBiaya)
    {
        $rincianBiaya->delete();

        return to_route('sppd.rincian_biaya.index', $sppd)->with('success', 'Data Rincian Biaya Perjalanan Dinas berhasil dihapus!');
    }
}
