<?php

namespace App\Http\Controllers;

use App\Http\Requests\RincianRequest;
use App\Models\AcuanBiaya;
use App\Models\BiayaPenginapan;
use App\Models\Golongan;
use App\Models\Kota;
use App\Models\Pegawai;
use App\Models\RincianBiaya;
use App\Models\Sppd;

class RincianBiayaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Sppd $sppd)
    {
        return view('layouts.rincian.rincian_biaya', [
            'tittle' => 'Rincian Biaya Perjalan Dinas',
            'rincian' => RincianBiaya::with(['sppd:id,full_no_sppd,no_sppd,tingkat_perjalanan_dinas,kegiatan_kode_rek,tempat_tujuan', 'sppd.pengikuts:id,sppd_id,nama_pengikut', 'sppd.diperintahs:id,sppd_id,nama_diperintah'])
                ->where('sppd_id', $sppd->id)
                ->get(),
            'sppd' => $sppd,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Sppd $sppd)
    {
        return view('layouts.rincian.create', [
            'tittle' => 'Tambah Data Rincian Biaya Perjalanan Dinas',
            'sppd' => $sppd,
            'pegawai' => $sppd->getCombinedNames(),
            'bbm' => $sppd->bbm('kota_tujuan', 'biaya', 'jenis_bbm')->get(),
            'biayaHarian' => AcuanBiaya::select('tingkat_jabatan_struktural', 'biaya_harian')->get(),
            'biayaInap' => BiayaPenginapan::select('tingkatan_jabatan', 'biaya')->get(),
            'golongan' => Golongan::select('nama_golongan')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RincianRequest $request, Sppd $sppd)
    {
        //menambah dan inisialisasi data ke dalam tabel
        $validatedData = $request->validated();

        $rincianBiaya = RincianBiaya::create($validatedData + ['sppd_id' => $sppd->id]);

        // Menyimpan data inap ke tabel inap
        if ($request->has('items')) {
            foreach ($request->items as $item) {
                $rincianBiaya->inaps()->create([
                    'sppd_id' => $sppd->id,
                    'permalam' => $item['permalam'],
                    'inap' => $item['inap'],
                ]);
            }
        }

        return to_route('sppd.rincian_biaya.index', $sppd)->with('success', 'Data Rincian Biaya Perjalanan Dinas berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\RincianBiaya  $rincianBiaya
     * @return \Illuminate\Http\Response
     */
    public function show(RincianBiaya $rincianBiaya)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\RincianBiaya  $rincianBiaya
     * @return \Illuminate\Http\Response
     */
    public function edit(Sppd $sppd, RincianBiaya $rincianBiaya)
    {
        //redirect halaman edit ke 404 jika function tidak kita gunakan
        if ($sppd->id != $rincianBiaya->sppd_id) {
            abort(404);
        }

        return view('layouts.rincian.edit', [
            'tittle' => 'Edit Data Rincian Biaya Perjalanan Dinas',
            'sppd' => $sppd,
            'rincian' => $rincianBiaya,
            'pegawai' => $sppd->getCombinedNames(),
            'biayaHarian' => AcuanBiaya::select('tingkat_jabatan_struktural', 'biaya_harian')->get(),
            'biayaInap' => BiayaPenginapan::select('tingkatan_jabatan', 'biaya')->get(),
            'inaps' => $rincianBiaya->inaps()->get(),
            'golongan' => Golongan::select('nama_golongan')->get(),
            'bbm' => $sppd->bbm('kota_tujuan', 'biaya', 'jenis_bbm')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\RincianBiaya  $rincianBiaya
     * @return \Illuminate\Http\Response
     */
    public function update(RincianRequest $request, Sppd $sppd, RincianBiaya $rincianBiaya)
    {
        //validasi data
        $validatedData = $request->validated();

        //update data
        $rincianBiaya->update($validatedData);

        // Menghapus data inap yang lama
        $rincianBiaya->inaps()->delete();

        // Menyimpan ulang data inap yang baru
        if ($request->has('items')) {
            foreach ($request->items as $item) {
                $rincianBiaya->inaps()->create([
                    'sppd_id' => $sppd->id,
                    'permalam' => $item['permalam'],
                    'inap' => $item['inap'],
                ]);
            }
        }
        return to_route('sppd.rincian_biaya.index', $sppd)->with('success', 'Data Rincian Biaya Perjalanan Dinas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\RincianBiaya  $rincianBiaya
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sppd $sppd, RincianBiaya $rincianBiaya)
    {
        $rincianBiaya->delete();
        $rincianBiaya->inaps()->delete();

        return to_route('sppd.rincian_biaya.index', $sppd)->with('success', 'Data Rincian Biaya Perjalanan Dinas berhasil dihapus!');
    }
}
