<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Pegawai;
use App\Models\Golongan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Divisi;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //menampilkan data dari tabel
        return view('layouts.pegawai.pegawai', [
            'pegawai' => Pegawai::all(),
            'divisi' => Divisi::select('id', 'kode_bidang')->distinct()->get(),
            'gol_pegawai' => Golongan::select('id', 'golongan', 'nama_golongan')->distinct()->get(),
            'jab_pegawai' => Jabatan::select('id', 'nama_jabatan')->distinct()->get(),
            'tittle' => 'Data Pegawai'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //menambah data pegawai
        return view('layouts.pegawai.create', [
            'divisi' => Divisi::select('id', 'kode_bidang')->distinct()->get(),
            'gol_pegawai' => Golongan::select('id', 'golongan', 'nama_golongan')->distinct()->get(),
            'jab_pegawai' => Jabatan::select('id', 'nama_jabatan')->distinct()->get(),
            'tittle' => 'Tambah Data Pegawai'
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
        //inisialisasi sebelum menambahkan data ke tabel
        $validatedData = $request->validate([
            'nip' => 'required|max:18|unique:pegawais',
            'divisi_id' => 'required',
            'nama' => 'required|max:255',
            'pangkat_gol' => 'required',
            'jab_nama_jabatan' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required|max:12',
            'email' => 'required|email|unique:pegawais'
        ]);

        // memasukan data ke dalam tabel
        Pegawai::create($validatedData);
        return redirect('/pegawai')->with('success', 'Data pegawai berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //redirect data ke 404 jika function tidak kita gunakan
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function edit(Pegawai $pegawai)
    {
        //memasukan data kedalam form edit
        return view('layouts.pegawai.edit', [
            'pegawai' => $pegawai,
            'divisi_peg' => Divisi::select('id', 'kode_bidang')->distinct()->get(),
            'golongan_peg' => Golongan::select('id', 'golongan', 'nama_golongan')->distinct()->get(),
            'jabatan_peg' => Jabatan::select('id', 'nama_jabatan')->distinct()->get(),
            'tittle' => 'Edit Data Pegawai'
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
        //update data ke dalam tabel pegawai
        $validatedData = $request->validate([
            'nip' => 'required|max:18',
            'divisi_id' => 'required',
            'nama' => 'required|max:255',
            'pangkat_gol' => 'required',
            'jab_nama_jabatan' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required|max:12',
            'email' => 'required|email'
        ]);

        Pegawai::where('id', $id)
            ->update($validatedData);

        return to_route('pegawai.index')->with('success', 'Data pegawai berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //menghapus data pegawai
        $request = Pegawai::destroy($id);
        return back()->with('success', 'Data pegawai berhasil dihapus!');
    }
}
