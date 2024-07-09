<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
    public function store(Request $request): string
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
    public function show(SuratMasuk $suratMasuk)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuratMasuk $suratMasuk)
    {
        return view('layouts.surat_masuk.edit', [
            'tittle' => 'Edit Data Surat Masuk',
            'surat_masuk' => $suratMasuk
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratMasuk $suratMasuk): RedirectResponse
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
    public function destroy($id)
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
