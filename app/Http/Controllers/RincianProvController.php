<?php

namespace App\Http\Controllers;

use App\Models\RincianProv;
use App\Http\Controllers\Controller;
use App\Http\Requests\RincianProvRequest;
use App\Models\AcuanBiaya;
use App\Models\AcuanTransportasi;
use App\Models\BiayaPenginapan;
use App\Models\Golongan;
use App\Models\Sppd;

class RincianProvController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Sppd $sppd)
    {
        return view('layouts.rincian_prov.index', [
            'tittle' => 'Rincian Biaya Perjalan Dinas Provinsi',
            'rincianProv' => RincianProv::with(['sppd:id,full_no_sppd,no_sppd,tingkat_perjalanan_dinas,kegiatan_kode_rek,tempat_tujuan', 'sppd.pengikuts:id,sppd_id,nama_pengikut', 'sppd.diperintahs:id,sppd_id,nama_diperintah'])
                ->where('sppd_id', $sppd->id)
                ->get(),
            'sppd' => $sppd,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Sppd $sppd)
    {
        return view('layouts.rincian_prov.create', [
            'tittle' => 'Tambah Data Rincian Biaya Perjalan Dinas Provinsi',
            'sppd' => $sppd,
            'pegawai' => $sppd->getCombinedNames(),
            'golongan' => Golongan::select('nama_golongan')->get(),
            'biayaHarian' => AcuanBiaya::select('tingkat_jabatan_struktural', 'biaya_harian')->get(),
            'biayaInap' => BiayaPenginapan::select('tingkatan_jabatan', 'biaya')->get(),
            'transport' => AcuanTransportasi::select('id', 'jenis_transportasi', 'kota_id', 'biaya_transportasi')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RincianProvRequest $request, Sppd $sppd)
    {
        $validateData = $request->validated();

        $rincianProv = RincianProv::create($validateData + ['sppd_id' => $sppd->id] + ['acuan_transportasi_id' => $request->acuan_transportasi_id]);

        // Menyimpan data inap ke tabel inap
        if ($request->has('items')) {
            foreach ($request->items as $item) {
                $rincianProv->inaps()->create([
                    'sppd_id' => $sppd->id,
                    'rincian_prov_id' => $rincianProv->id,
                    'permalam' => $item['permalam'],
                    'inap' => $item['inap'],
                ]);
            }
        }

        return to_route('sppd.rincian_prov.index', $sppd->id)->with('success', 'Data Rincian Biaya Perjalan Dinas Provinsi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(RincianProv $rincianProv)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sppd $sppd, RincianProv $rincianProv)
    {
        //redirect halaman edit ke 404 jika function tidak kita gunakan
        if ($sppd->id != $rincianProv->sppd_id) {
            abort(404);
        }

        return view('layouts.rincian_prov.edit', [
            'tittle' => 'Edit Data Rincian Biaya Perjalan Dinas Provinsi',
            'sppd' => $sppd,
            'rincianProv' => $rincianProv,
            'pegawai' => $sppd->getCombinedNames(),
            'golongan' => Golongan::select('nama_golongan')->get(),
            'biayaHarian' => AcuanBiaya::select('tingkat_jabatan_struktural', 'biaya_harian')->get(),
            'biayaInap' => BiayaPenginapan::select('tingkatan_jabatan', 'biaya')->get(),
            'transport' => AcuanTransportasi::select('id', 'jenis_transportasi', 'kota_id', 'biaya_transportasi')->get(),
            'inaps' => $rincianProv->inaps()->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RincianProvRequest $request, Sppd $sppd, RincianProv $rincianProv)
    {
        //validasi data
        $validatedData = $request->validated();

        //update data
        $rincianProv->update($validatedData + ['acuan_transportasi_id' => $request->acuan_transportasi_id]);

        // Menghapus data inap yang lama
        $rincianProv->inaps()->delete();

        // Menyimpan ulang data inap yang baru
        if ($request->has('items')) {
            foreach ($request->items as $item) {
                $rincianProv->inaps()->create([
                    'sppd_id' => $sppd->id,
                    'rincian_prov_id' => $rincianProv->id,
                    'permalam' => $item['permalam'],
                    'inap' => $item['inap'],
                ]);
            }
        }
        return to_route('sppd.rincian_prov.index', $sppd->id)->with('success', 'Data Rincian Biaya Perjalanan Dinas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sppd $sppd, $id)
    {
        $rincianProv = RincianProv::find($id);
        $rincianProv->delete();

        // Menghapus data inap yang lama
        $rincianProv->inaps()->delete();

        return to_route('sppd.rincian_prov.index', $sppd->id)->with('success', 'Data Rincian Biaya Perjalan Dinas Provinsi berhasil di hapus!');
    }
}
