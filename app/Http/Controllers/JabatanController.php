<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //menampilkan data dari tabel
        return view ('layouts.jabatan', [
            'jabatan' => Jabatan::all(),
            'tittle' => 'Data Jabatan'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //menambah data jabatan
        return view ('Layouts.Jabatan.create', [
            'tittle' => 'Tambah Data Jabatan'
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
        //menambah data ke dalam tabel
        $validatedData = $request->validate([
            'nama_jabatan' => 'required|unique:jabatans',
            'kode_jabatan' => 'required|unique:jabatans',
            'level' => 'required',
            'atasan' => 'required|max:255'
        ]);

        // memasukan data ke dalam tabel
        Jabatan::create($validatedData);

        // menampilkan pesan atau alert      
        return redirect()->route('jabatan.index')->with('success', 'Data jabatan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Jabatan  $jabatan
     * @return \Illuminate\Http\Response
     */
    public function show(Jabatan $jabatan)
    {
        //redirect data ke 404 jika function tidak kita gunakan
        abort (404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Jabatan  $jabatan
     * @return \Illuminate\Http\Response
     */
    public function edit(Jabatan $jabatan)
    {
        //mengambil data pada form
        return view('layouts.jabatan.edit', [
            'jab' => $jabatan,
            'jabatan' => Jabatan::all(),
            'tittle' => 'Edit Data Jabatan'
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateJabatanRequest  $request
     * @param  \App\Models\Jabatan  $jabatan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //edit data jabatan
        $jabatan = Jabatan::findorfail($id);

        // Inisialisasi aturan validasi
        $rules = [
            'level' => 'required',
            'atasan' => 'required'
        ];
        
        // Validasi field 'nama jabatan' jika diubah
        if($request->nama_jabatan != $jabatan->nama_jabatan){
            $rules['nama_jabatan'] = 'required|unique:jabatans';
         }
        
        // Validasi field 'kode jabatan' jika diubah
         if($request->kode_jabatan != $jabatan->kode_jabatan){
            $rules['kode_jabatan'] = 'required|unique:jabatans';
        }
        
         // Lakukan validasi dengan aturan yang telah diinisialisasi
        $request->validate($rules);
        $jabatan->update($request->all());

        return redirect()->route('jabatan.index')->with('success', 'Data jabatan berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Jabatan  $jabatan
     * @return \Illuminate\Http\Response
     */
    public function destroy(Jabatan $jabatan)
    {
        //hapus data
        Jabatan::destroy($jabatan->id);
        return back()->with('success', 'Data jabatan berhasil dihapus!');
    }
}
