<?php

namespace App\Http\Controllers;

use App\Models\Golongan;
use Illuminate\Http\Request;

class GolonganController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //menampilkan data golongan
        return view ('layouts.golongan', [
            'golongan' => Golongan::all(),
            'tittle' => 'Data Golongan'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //membuat form tambah data
        return view('Layouts.Golongan.create', [
            'tittle' => 'Tambah Data Golongan'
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
           //menambah dan inisialisasi data ke dalam tabel
            $validatedData = $request->validate([
            'golongan' => 'required|unique:golongans',
            'nama_golongan' => 'required|unique:golongans',
            'uraian' => 'required|max:255'
        ]);

            // memasukan data ke dalam tabel
            Golongan::create($validatedData);
    
            // menampilkan pesan atau alert      
            return redirect('/golongan')->with('success', 'Data Golongan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Golongan  $golongan
     * @return \Illuminate\Http\Response
     */
    public function show(Golongan $golongan)
    {
        //redirect data ke 404 jika function tidak kita gunakan
        abort (404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Golongan  $golongan
     * @return \Illuminate\Http\Response
     */
    public function edit(Golongan $golongan)
    {
        //menampilkan data ke form edit
        return view('Layouts.Golongan.edit', [
            'gol' => $golongan,
            'golongan' => Golongan::all(),
            'tittle' => 'Edit Data Golongan'
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Golongan  $golongan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Temukan data berdasarkan id
        $golongan = Golongan::findorfail($id);
        
        // Inisialisasi aturan validasi
        $rules = [
            'uraian' => 'required'
        ];
        
        // Validasi field 'golongan' jika diubah
        if($request->golongan != $golongan->golongan){
            $rules['golongan'] = 'required|unique:golongans';
        }

        // Validasi field 'nama_golongan' jika diubah
        if($request->nama_golongan != $golongan->nama_golongan){
            $rules['nama_golongan'] = 'required|unique:golongans';
        }

        // Lakukan validasi dengan aturan yang telah diinisialisasi
        $request->validate($rules);
        
        // Update data
        $golongan->update($request->all());

        return to_route('golongan.index')->with('success', 'Data golongan berhasil di Edit!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Golongan  $golongan
     * @return \Illuminate\Http\Response
     */
    public function destroy(Golongan $golongan)
    {
        //hapus data
        Golongan::destroy($golongan->id);
    
        // menampilkan pesan atau alert  
        return back()->with('success', 'Data golongan berhasil dihapus!');
    }
}
