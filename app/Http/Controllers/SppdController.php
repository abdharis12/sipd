<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use App\Models\Pegawai;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Divisi;
use Illuminate\Support\Facades\View;

class SppdController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //menampilkan data
        return view('layouts.sppd', [
            'sppds' => Sppd::with('divisi')->get(),
            'divisi' => Divisi::get(),
            'var_pegawai' => Pegawai::get(),
            'var_kegiatan' => Kegiatan::get(),
            'tittle' => 'Surat Perintah Perjalanan Dinas'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //menambahkan data ke dalam tabel
        return view('layouts.sppd.create', [
            'tittle' => 'Tambah Data SPPD'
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
            // 'no_sppd' => 'required|unique:sppds',
            'memerintah_pegawai_nama' => 'required',
            'diperintah_pegawai_nama' => 'required',
            'tingkat_perjalanan_dinas' => 'required',
            'maksud' => 'required|max:255',
            'tempat_berangkat' => 'required',
            'tempat_tujuan' => 'required',
            'lama_perjalanan' => 'required',
            'kendaraan' => 'required',
            'tgl_berangkat' => 'required|date',
            'tgl_kembali' => 'required',
            'kegiatan_kode_rek' => 'required',
            'kegiatan_nilai' => 'required',
            'tgl_surat' => 'required',
            'ket' => 'required',
            'divisi_id' => 'required'
        ]);

        // memasukan data ke dalam tabel
        Sppd::create($validatedData);
        return back()->with('success', 'Data SPPD berhasil ditambahkan!');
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
        abort (404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function edit(Sppd  $sppd)
    {
         //memasukan data kedalam form edit
         return view('layouts.sppd.edit', [
            'var_sppd' => $sppd,
            'data_sppd' => Sppd::get(),
            'var_pegawai' => Pegawai::get(),
            'var_kegiatan' => Kegiatan::get(),
            'var_divisi' => Divisi::get(),
            'tittle' => 'Edit Data SPPD'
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
        //inisialisasi sebelum menambahkan data ke tabel
        $validatedData = $request->validate([
            // 'no_sppd' => 'required|max:255',
            'memerintah_pegawai_nama' => 'required',
            'diperintah_pegawai_nama' => 'required',
            'tingkat_perjalanan_dinas' => 'required',
            'maksud' => 'required|max:255',
            'tempat_berangkat' => 'required',
            'tempat_tujuan' => 'required',
            'lama_perjalanan' => 'required',
            'kendaraan' => 'required',
            'tgl_berangkat' => 'required',
            'tgl_kembali' => 'required',
            'kegiatan_kode_rek' => 'required',
            'kegiatan_nilai' => 'required',
            'tgl_surat' => 'required',
            'ket' => 'required'
        ]);

        // memasukan data ke dalam tabel
        Sppd::where('id', $id)->update($validatedData);
        return to_route('sppd.index')->with('success', 'Data SPPD berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //menghapus data SPPS
        Sppd::destroy($id);
        return back()->with('success', 'Data SPPD berhasil dihapus!');
    }

}
