<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // menampilkan semua data divisi
        return view('layouts.divisi.divisi', [
            'tittle' => 'Data Divisi',
            'divisi' => Divisi::get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('layouts.divisi.create', [
            'tittle' => 'Data Divisi',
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
        //
        $validateData = $request->validate([
            'nama_bidang' => 'required',
            'kode_bidang' => 'required',
        ]);

        Divisi::create($validateData);

        return redirect('/divisi')->with('success', 'Data Divisi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Divisi  $divisi
     * @return \Illuminate\Http\Response
     */
    public function show(Divisi $divisi)
    {
        //
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Divisi  $divisi
     * @return \Illuminate\Http\Response
     */
    public function edit(Divisi $divisi)
    {
        //
        return view('layouts.divisi.edit', [
            'tittle' => 'Edit Data Bidang',
            'div' => $divisi,
            'divisi' => Divisi::get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Divisi  $divisi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Divisi $divisi)
    {
        //
        $divisi = Divisi::findorfail($divisi->id);

        $validateData = $request->validate([
            'nama_bidang' => 'required',
            'kode_bidang' => 'required',
        ]);

        Divisi::where('id', $divisi->id)->update($validateData);

        return redirect('/divisi')->with('success', 'Data Divisi berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Divisi  $divisi
     * @return \Illuminate\Http\Response
     */
    public function destroy(Divisi $divisi)
    {
        //
        $divisi->destroy($divisi->id);

        return back()->with('success', 'Data Divisi berhasil dihapus!');
    }
}


//Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id
