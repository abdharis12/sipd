<?php

namespace App\Http\Controllers;

use App\Models\Kota;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('layouts.kota.index', [
            'kota' => Kota::all(),
            'tittle' => 'Data Kota di Indonesia',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.kota.create', [
            'tittle' => 'Tambah Data Kota di Indonesia',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'kota' => 'required',
        ]);

        Kota::create($validateData);
        return back()->with('success', 'Data Kota Berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kota $kota)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kota = Kota::findorfail($id);
        return view('layouts.kota.edit', [
            'kota' => $kota,
            'tittle' => 'Edit Data Kota di Indonesia',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validateData = $request->validate([
            'kota' => 'required',
        ]);

        $kota = Kota::findorfail($id);
        $kota->update($validateData);

        return to_route('kota.index')->with('success', 'Data Kota Berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kota = Kota::find($id);
        $kota->delete();
        return back()->with('success', 'Data Kota Berhasil dihapus!');
    }
}
