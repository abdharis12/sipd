<?php

namespace App\Http\Controllers;

use App\Models\AcuanTransportasi;
use App\Models\Kota;
use Illuminate\Http\Request;

class AcuanTransportasiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('layouts.acuan_transportasi.acuan_transportasi', [
            'tittle' => 'Data Acuan Biaya Transportasi',
            'transportasi' => AcuanTransportasi::all(),
            'kota' => Kota::select('kota')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('layouts.acuan_transportasi.create', [
            'tittle' => 'Tambah Data Acuan Biaya Transportasi'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'jenis_transportasi' => 'required',
            'kota_asal' => 'required',
            'kota_id' => 'required',
            'biaya_transportasi' => 'required',
        ]);

        AcuanTransportasi::create($validateData);

        return to_route('acuan_transportasi.index')->with('success', 'Data Acuan Transportasi Berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AcuanTransportasi  $acuanTransportasi
     * @return \Illuminate\Http\Response
     */
    public function show(AcuanTransportasi $acuanTransportasi)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AcuanTransportasi  $acuanTransportasi
     * @return \Illuminate\Http\Response
     */
    public function edit(AcuanTransportasi $acuanTransportasi)
    {
        return view('layouts.acuan_transportasi.edit', [
            'tittle' => 'Edit Data Acuan Transportasi',
            'transportasi' => $acuanTransportasi,
            'kota' => Kota::select('kota')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AcuanTransportasi  $acuanTransportasi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AcuanTransportasi $acuanTransportasi)
    {
        $validateData = $request->validate([
            'jenis_transportasi' => 'required',
            'kota_asal' => 'required',
            'kota_id' => 'required',
            'biaya_transportasi' => 'required',
        ]);

        AcuanTransportasi::where('id', $acuanTransportasi->id)
            ->update($validateData);

        return to_route('acuan_transportasi.index')->with('success', 'Data Acuan Transportasi Berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AcuanTransportasi  $acuanTransportasi
     * @return \Illuminate\Http\Response
     */
    public function destroy(AcuanTransportasi $acuanTransportasi)
    {
        $acuanTransportasi->delete();
        return to_route('acuan_transportasi.index')->with('success', 'Data Acuan Transportasi Berhasil dihapus!');
    }
}
