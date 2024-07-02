<?php

namespace App\Http\Controllers;

use App\Models\DasarHukum;
use Illuminate\Http\Request;

class DasarHukumController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //menampilkan seluruh data
        return view('layouts.dasar_hukum.dasar_hukum', [
            'tittle' => 'Master Data Dasar Hukum',
            'dasarhukums' => DasarHukum::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //menampilkan form tambah data dasar hukum
        return view('layouts.dasar_hukum.create', [
            'tittle' => 'Tambah Data Master Dasar Hukum'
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
        //validasi data
        $validatedData = $request->validate([
            'dasar_hukum' => 'required'
        ]);

        //memasukan data ke tabel
        DasarHukum::create($validatedData);

        //redirect dan menampilkan pesan
        return to_route('dasar_hukum.index')->with('success', 'Master Data Dasar Hukum berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //redirect data
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\DasarHukum  $dasar
     * @return \Illuminate\Http\Response
     */
    public function edit(DasarHukum $dasar_hukum)
    {
        //menampilkan data ke dalam form
        return view('layouts.dasar_hukum.edit', [
            'tittle' => 'Edit Master Data Dasar Hukum',
            'dasar_hukum' => $dasar_hukum,
            'dasarhukums' => DasarHukum::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //masukan data ke dalam database
        $validatedData = $request->validate([
            'dasar_hukum' => 'required'
        ]);

        DasarHukum::where('id', $id)
            ->update($validatedData);

        return to_route('dasar_hukum.index')->with('success', 'Master Data Dasar Hukum berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //menghapus data dasar
        DasarHukum::destroy($id);

        //redirect halaman ketika berhasil dihapus dengan alert
        return back()->with('success', 'Master Data Dasar Hukum berhasil dihapus!');
    }
}
