<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use App\Models\Pegawai;
use App\Models\Pengikut;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class PengikutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Sppd $sppd)
    {
        // Menggunakan eager loading untuk memuat relasi 'pengikuts'
        $pengikuts = Pengikut::with('sppd')
                                ->where('sppd_id', $sppd->id)
                                ->get();

        return view('layouts.pengikut', [
            'tittle' => 'Pegawai Pengikut',
            'sppd' => $sppd,
            'pengikuts' => $pengikuts
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Sppd $sppd)
    {
        //menampilkan data
        return view('layouts.pengikut.create', [
            'tittle' => 'Tambah Data Pengikut',
            'sppd' => $sppd,
            'pegawais' => Pegawai::all()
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
            'nip_pengikut' => 'required',
            'nama_pengikut' => [ 'required',
                    Rule::unique('pengikuts', 'nama_pengikut')->where('sppd_id', $sppd->id)
                ],
            'jabatan_pengikut' => 'required'
        ]);

        // Menambah dan inisialisasi data ke dalam tabel
        Pengikut::create($validatedData + ['sppd_id' => $sppd->id]);

        // menampilkan pesan atau alert
        return to_route('sppd.pengikut.index', $sppd)->with('success', 'Data Pengikut berhasil ditambahkan!');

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
    public function edit(Sppd $sppd, Pengikut $pengikut)
    {
        //redirect ke halaman 404 jika id sppd tidak sama dengan sppd_id untuk keamanan
        if ($sppd->id != $pengikut->sppd_id){
            abort (404);
        }
        //memasukan data kedalam form edit
        return view('layouts.pengikut.edit', [
            'tittle' => 'Edit Data Pengikut',
            'sppd' => $sppd,
            'pengikut' => $pengikut,
            'pegawais' => Pegawai::all()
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
            'nip_pengikut' => 'required',
            'nama_pengikut' => 'required',
            'jabatan_pengikut' => 'required'
        ]);

        // Update data ke dalam tabel pengikut
        $pengikut = Pengikut::findOrFail($id);
        $pengikut->update($validatedData);

        return to_route('sppd.pengikut.index', $sppd)->with('success', 'Data Pengikut berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($sppd, Pengikut $pengikut)
    {
        // Hapus data dasar berdasarkan objek $pengikut
        $pengikut->delete();

        // Menampilkan pesan atau alert
        return to_route('sppd.pengikut.index', $sppd)->with('success', 'Data Pengikut berhasil dihapus!');
    }

}
