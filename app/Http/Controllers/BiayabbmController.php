<?php

namespace App\Http\Controllers;

use App\Models\BiayaBbm;
use Illuminate\Http\Request;

class BiayabbmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('layouts.bbm.bbm', [
            'tittle' => 'Biaya BBM',
            'biayabbms' => BiayaBbm::select('id', 'kota_tujuan', 'liter', 'biaya', 'jenis_bbm', 'harga_bbm')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.bbm.create', [
            'tittle' => 'Create Biaya BBM',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'kota_tujuan' => 'required',
            'liter' => 'required',
            'biaya' => 'required',
            'jenis_bbm' => 'required',
            'harga_bbm' => 'required',
        ]);

        BiayaBbm::create($validateData);
        return back()->with('success', 'Data Biaya BBM Berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(BiayaBbm $biayaBbm)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BiayaBbm $biayaBbm, $id)
    {
        return view('layouts.bbm.edit', [
            'tittle' => 'Edit Data Biaya BBM',
            'biayabbm' => $biayaBbm->findorfail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validateData = $request->validate([
            'kota_tujuan' => 'required',
            'liter' => 'required',
            'biaya' => 'required',
            'jenis_bbm' => 'required',
            'harga_bbm' => 'required',
        ]);
        BiayaBbm::where('id', $id)->update($validateData);
        return to_route('bbm.index')->with('success', 'Data Biaya BBM Berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        BiayaBbm::destroy($id);
        return back()->with('success', 'Data Biaya BBM Berhasil dihapus!');
    }
}
