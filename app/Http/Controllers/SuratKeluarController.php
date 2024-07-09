<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuratKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
            'lampiran' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:4072',
        ]);

        if ($request->has('lampiran')) {
            $file = $request->file('lampiran');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('surat_masuk', $filename, 'public');
            $validateData['lampiran'] = $path;
        }

        SuratMasuk::create($validateData);

        return to_route('surat_masuk.index')->with('success', 'Data Surat Masuk Berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(SuratKeluar $suratKeluar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuratKeluar $suratKeluar)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratKeluar $suratKeluar)
    {
        $validateData = $request->validate([
            'nomor_surat' => 'required',
            'tanggal_surat' => 'required|date_format:Y-m-d',
            'pengirim' => 'required',
            'perihal' => 'required',
            'status' => 'required',
            'lampiran' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:4072',
        ]);

        if ($request->has('lampiran')) {
            // Hapus lampiran lama jika ada
            if ($suratMasuk->lampiran) {
                Storage::disk('public')->delete($suratMasuk->lampiran);
            }

            $file = $request->file('lampiran');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('surat_masuk', $filename, 'public');
            $validateData['lampiran'] = $path;
        }

        // Update data
        $suratMasuk->update($validateData);

        return redirect()->route('surat_masuk.index')->with('success', 'Data Surat Masuk Berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuratKeluar $suratKeluar)
    {
        $suratMasuk = SuratMasuk::findOrFail($id);

        // Hapus lampiran jika ada
        if ($suratMasuk->lampiran) {
            Storage::disk('public')->delete($suratMasuk->lampiran);
        }

        $suratMasuk->delete();
        return to_route('surat_masuk.index')->with('success', 'Data Surat Masuk Berhasil dihapus!');
    }
}
