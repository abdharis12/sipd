<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('layouts.surat_keluar.surat_keluar', [
            'tittle' => 'Surat Keluar',
            'surat_keluar' => SuratKeluar::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.surat_keluar.create', [
            'tittle' => 'Create Surat Keluar'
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
            'penerima' => 'required',
            'perihal' => 'required',
            'status' => 'required',
            'lampiran' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:4072',
        ]);

        if ($request->has('lampiran')) {
            $file = $request->file('lampiran');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('surat_keluar', $filename, 'public');
            $validateData['lampiran'] = $path;
        }

        SuratKeluar::create($validateData);

        return to_route('surat_keluar.index')->with('success', 'Data Surat Keluar Berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(SuratKeluar $suratKeluar)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuratKeluar $suratKeluar)
    {
        return view('layouts.surat_keluar.edit', [
            'tittle' => 'Edit Surat Keluar',
            'surat_keluar' => $suratKeluar
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratKeluar $suratKeluar)
    {
        $validateData = $request->validate([
            'nomor_surat' => 'required',
            'tanggal_surat' => 'required|date_format:Y-m-d',
            'penerima' => 'required',
            'perihal' => 'required',
            'status' => 'required',
            'lampiran' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:4072',
        ]);

        if ($request->has('lampiran')) {
            // Hapus lampiran lama jika ada
            if ($suratKeluar->lampiran) {
                Storage::disk('public')->delete($suratKeluar->lampiran);
            }

            $file = $request->file('lampiran');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('surat_keluar', $filename, 'public');
            $validateData['lampiran'] = $path;
        }

        // Update data
        $suratKeluar->update($validateData);

        return redirect()->route('surat_keluar.index')->with('success', 'Data Surat Keluar Berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuratKeluar $suratKeluar)
    {
        $suratKeluar = SuratKeluar::findOrFail($suratKeluar->id);

        // Hapus lampiran jika ada
        if ($suratKeluar->lampiran) {
            Storage::disk('public')->delete($suratKeluar->lampiran);
        }

        $suratKeluar->delete();
        return to_route('surat_keluar.index')->with('success', 'Data Surat Keluar Berhasil dihapus!');
    }
}
