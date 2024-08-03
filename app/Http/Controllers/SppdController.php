<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use App\Models\Pegawai;
use App\Models\Kegiatan;
use App\Http\Controllers\Controller;
use App\Http\Requests\SppdRequest;
use App\Models\Divisi;
use Carbon\Carbon;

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
        return view('layouts.sppd.sppd', [
            'sppds' => Sppd::with('divisi')
                ->get(),
            'divisi' => Divisi::select('id', 'kode_bidang')->get(),
            'var_pegawai' => Pegawai::select('id', 'nama', 'jab_nama_jabatan')->get(),
            'var_kegiatan' => Kegiatan::select('kode_rek')->get(),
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
            'tittle' => 'Tambah Data SPPD',
            'divisi' => Divisi::select('id', 'kode_bidang')->get(),
            'var_pegawai' => Pegawai::select('id', 'nama', 'jab_nama_jabatan')->get(),
            'var_kegiatan' => Kegiatan::select('kode_rek')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SppdRequest $request)
    {
        try {
            //menambah dan inisialisasi data ke dalam tabel
            $validatedData = $request->validated();

            // memasukan data ke dalam tabel
            Sppd::create($validatedData);

            // menampilkan pesan atau alert
            return back()->with('success', 'Data SPPD berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Data SPPD gagal ditambahkan!');
        }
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
    public function edit(Sppd  $sppd)
    {
        // Format tanggal
        $sppd->tgl_berangkat = Carbon::parse($sppd->tgl_berangkat)->format('Y-m-d');
        $sppd->tgl_kembali = Carbon::parse($sppd->tgl_kembali)->format('Y-m-d');

        //memasukan data kedalam form edit
        return view('layouts.sppd.edit', [
            'var_sppd' => $sppd,
            'var_pegawai' => Pegawai::select('id', 'nama', 'jab_nama_jabatan')->get(),
            'var_kegiatan' => Kegiatan::select('kode_rek')->get(),
            'divisi' => Divisi::select('id', 'kode_bidang')->get(),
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
    public function update(SppdRequest $request, $id)
    {
        //inisialisasi sebelum menambahkan data ke tabel
        $validatedData = $request->validated();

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
    public function destroy(Sppd $sppd)
    {
        $sppd = Sppd::findorfail($sppd->id);
        $sppd->delete();
        $sppd->diperintahs()->delete();
        $sppd->pengikuts()->delete();
        $sppd->rincian()->delete();
        $sppd->dasar()->delete();

        return back()->with('success', 'Data SPPD berhasil dihapus!');
    }
}
