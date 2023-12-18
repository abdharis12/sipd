<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use App\Models\Dasar;
use App\Models\DasarHukum;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DasarController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Sppd $sppd)
    {
        // Menampilkan data dasar hukum berdasarkan ID sppd
        return view('layouts.dasar', [
            'tittle' => 'Dasar Hukum',
            'sppd' => $sppd,
            'dasars' => Dasar::where('sppd_id', $sppd->id)->get(),
            'dasarhukums' => DasarHukum::all()
            ]);
    }

    /**
     * Show the form for creating a new resource.`
     *`
     * @return \Illuminate\Http\Response
     */
    public function create(Sppd $sppd)
    {
        //Menampilkan form tambah data
        return view('layouts.dasar.create', [
            'tittle' => 'Tambah Data Dasar',
            'sppd' => $sppd,
            'dasarhukums' => DasarHukum::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Sppd $sppd)
    {
        //menambah dan inisialisasi data ke dalam tabel
        $validatedData = $request->validate([
            'dasar' => 'required'
        ]);

        // Menambah dan inisialisasi data ke dalam tabel
        $dasar = Dasar::create($validatedData + ['sppd_id' => $sppd->id]);

        // menampilkan pesan atau alert
        return to_route('sppd.dasar.index', $sppd)->with('success', 'Data Dasar berhasil ditambahkan!');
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
     * @return \Illuminate\Http\Response
     */
    public function edit(Sppd $sppd, Dasar $dasar)
    {
        //redirect ke halaman 404 jika id sppd tidak sama dengan sppd_id untuk keamanan
        if ($sppd->id != $dasar->sppd_id){
            abort (404);
        }
        //memasukan data kedalam form edit
        return view('layouts.dasar.edit', [
            'tittle' => 'Edit Data Dasar',
            'sppd' => $sppd,
            'dasar' => $dasar,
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
    public function update($sppd, Request $request, $id)
    {
        // Validasi data
        $validatedData = $request->validate([
            'dasar' => 'required',
        ]);

        // Update data ke dalam tabel dasar
        $dasar = Dasar::findOrFail($id);
        $dasar->update($validatedData);

        return to_route('sppd.dasar.index', $sppd)->with('success', 'Data Dasar berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($sppd, Dasar $dasar)
    {
        // Hapus data dasar berdasarkan objek $dasar
        $dasar->delete();

        // Menampilkan pesan atau alert
        return to_route('sppd.dasar.index', $sppd)->with('success', 'Data Dasar berhasil dihapus!');
    }
}


//Developed with ❤️ by Abdul Haris https://abdul-haris.ahda.my.id
