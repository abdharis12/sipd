<?php

namespace App\Http\Controllers;

use App\Models\AcuanBiaya;
use Illuminate\Http\Request;

class AcuanBiayaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('layouts.acuan_biaya.acuan_biaya', [
            'tittle' => 'Master Biaya Harian',
            'acuan_biayas' => AcuanBiaya::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('layouts.acuan_biaya.create', [
            'tittle' => 'Master Biaya Harian',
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
            'tingkat_jabatan_struktural' => 'required',
            'biaya_harian' => 'required',
        ]);

        AcuanBiaya::create($validateData);

        return back()->with('success', 'Data Biaya Harian Berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AcuanBiaya  $acuanBiaya
     * @return \Illuminate\Http\Response
     */
    public function show(AcuanBiaya $acuanBiaya)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AcuanBiaya  $acuanBiaya
     * @return \Illuminate\Http\Response
     */
    public function edit(AcuanBiaya $acuanBiaya)
    {
        return view('layouts.acuan_biaya.edit', [
            'tittle' => 'Master Biaya Harian',
            'acuan_biaya' => $acuanBiaya,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AcuanBiaya  $acuanBiaya
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AcuanBiaya $acuanBiaya)
    {
        $validateData = $request->validate([
            'tingkat_jabatan_struktural' => 'required',
            'biaya_harian' => 'required',
        ]);
        AcuanBiaya::where('id', $acuanBiaya->id)->update($validateData);
        return to_route('acuan_biaya.index')->with('success', 'Data Biaya Harian Berhasil Diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AcuanBiaya  $acuanBiaya
     * @return \Illuminate\Http\Response
     */
    public function destroy(AcuanBiaya $acuanBiaya)
    {
        AcuanBiaya::destroy($acuanBiaya->id);

        return back()->with('success', 'Data Biaya Harian Berhasil Dihapus!');
    }
}
