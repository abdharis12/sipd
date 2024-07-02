<?php

namespace App\Http\Controllers;

use App\Models\BiayaPenginapan;
use Illuminate\Http\Request;

class BiayapenginapanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('layouts.penginapan.penginapan', [
            'biayaPenginapan' => BiayaPenginapan::all(),
            'tittle' => 'Biaya Penginapan',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.penginapan.create', [
            'tittle' => 'Tambah Data Biaya Penginapan',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validasi data
        $validatedData = $request->validate([
            'tingkatan_jabatan' => 'required',
            'biaya' => 'required'
        ]);

        //memasukan data ke dalam tabel
        BiayaPenginapan::create($validatedData);
        return to_route('penginapan.index')->with('success', 'Data biaya penginapan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(BiayaPenginapan $biayaPenginapan)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BiayaPenginapan $biayaPenginapan, $id)
    {
        return view('layouts.penginapan.edit', [
            'tittle' => 'Edit Data Biaya Penginapan',
            'penginapan' => $biayaPenginapan->findorfail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //validasi data
        $validatedData = $request->validate([
            'tingkatan_jabatan' => 'required',
            'biaya' => 'required'
        ]);

        //memasukan data ke dalam tabel
        BiayaPenginapan::where('id', $id)->update($validatedData);
        return to_route('penginapan.index')->with('success', 'Data biaya penginapan berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //menghapus data
        BiayaPenginapan::destroy($id);
        return back()->with('success', 'Data biaya penginapan berhasil dihapus!');
    }
}
