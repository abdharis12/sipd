<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuratMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('layouts.surat_masuk.surat_masuk', [
            'tittle' => 'Data Surat Masuk',
            'surat_masuk' => SuratMasuk::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.surat_masuk.create', [
            'tittle' => 'Data Surat Masuk',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'nomor_surat' => 'required',
            'tanggal_surat' => 'required|date',
            'pengirim' => 'required',
            'perihal' => 'required',
            'status' => 'required',
            'lampiran' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:3072'
        ]);

        if ($request->hasFile('lampiran')) {
            $validateData['lampiran'] = $request->file('lampiran')->store('lampiran-surat-masuk');
        }
        dd($validateData);

        SuratMasuk::create($validateData);

        return to_route('surat_masuk.index')->with('success', 'Data Surat Masuk Berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(SuratMasuk $suratMasuk)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuratMasuk $suratMasuk)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratMasuk $suratMasuk)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $suratMasuk = SuratMasuk::find($id);
        $suratMasuk->delete();
        return to_route('surat_masuk.index')->with('success', 'Data Surat Masuk Berhasil dihapus!');
    }
}
