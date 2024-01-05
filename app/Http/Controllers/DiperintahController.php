<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiperintahRequest;
use App\Models\Diperintah;
use App\Models\Pegawai;
use App\Models\Sppd;

class DiperintahController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Sppd $sppd)
    {
        // Menggunakan eager loading untuk memuat relasi 'diperintah'
        $diperintah = Diperintah::with('sppd')
                                ->where('sppd_id', $sppd->id)
                                ->get();

        return view('layouts.diperintah', [
            'tittle' => 'Pegawai yang Diperintah',
            'sppd_index' => $sppd,
            'diperintah' => $diperintah
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Sppd $sppd)
    {
        return view('layouts.diperintah.create', [
            'tittle' => 'Tambah Data Pegawai yang Diperintah',
            'sppd' => $sppd,
            'pegawai' => Pegawai::select('id', 'nip', 'nama', 'jab_nama_jabatan', 'pangkat_gol')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DiperintahRequest $request, Sppd $sppd)
    {
        // Validasi data dengan rule menggunakan laravel request validation
        $validatedData = $request->validated();

        Diperintah::create($validatedData + ['sppd_id' => $sppd->id]);

        return to_route('sppd.diperintah.index', $sppd->id)->with('success', 'Data Diperintah Berhasil Ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Diperintah  $diperintah
     * @return \Illuminate\Http\Response
     */
    public function show(Diperintah $diperintah)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Diperintah  $diperintah
     * @return \Illuminate\Http\Response
     */
    public function edit(Sppd $sppd, Diperintah $diperintah)
    {
        if ($diperintah->sppd_id != $sppd->id) {
            abort(403);
        }

        return view('layouts.diperintah.edit', [
            'tittle' => 'Edit Data Pegawai yang Diperintah',
            'sppd' => $sppd,
            'pegawai' => Pegawai::select('id', 'nip', 'nama', 'jab_nama_jabatan', 'pangkat_gol')->get(),
            'diperintah' => $diperintah,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Diperintah  $diperintah
     * @return \Illuminate\Http\Response
     */
    public function update(Sppd $sppd, Diperintah $diperintah, DiperintahRequest $request)
    {
        $validateData = $request->validated();

        $diperintah->update($validateData);

        return to_route('sppd.diperintah.index', $sppd->id)->with('success', 'Data Diperintah Berhasil Diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Diperintah  $diperintah
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sppd $sppd, Diperintah $diperintah)
    {
        $diperintah->delete();

        return to_route('sppd.diperintah.index', $sppd->id)->with('success', 'Data Diperintah Berhasil Dihapus!');
    }
}
