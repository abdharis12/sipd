<?php

namespace App\Http\Controllers;

use App\Models\AcuanBiaya;
use App\Models\BiayaBbm;
use App\Models\BiayaPenginapan;
use App\Models\RincianBiaya;
use App\Models\Sppd;
use Illuminate\Http\Request;

class RincianBiayaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Sppd $sppd)
    {
        return view('layouts.rincian_biaya', [
            'tittle' => 'Rincian Biaya Perjalan Dinas',
            'rincian' => RincianBiaya::with(['sppd:id,full_no_sppd,no_sppd,tingkat_perjalanan_dinas,kegiatan_kode_rek', 'sppd.pengikuts:id,sppd_id,nama_pengikut', 'sppd.diperintahs:id,sppd_id,nama_diperintah'])
                ->where('sppd_id', $sppd->id)
                ->get(),
            'sppd' => $sppd
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Sppd $sppd)
    {
        //mengabungkan data diperintah dan pengikut berdasarkan sppd
        $combinedNames = [];
        foreach ($sppd->diperintahs as $diperintah) {
            $combinedNames[] = $diperintah->nama_diperintah;
        }
        foreach ($sppd->pengikuts as $pengikut) {
            $combinedNames[] = $pengikut->nama_pengikut;
        }
        $combinedNames = array_unique($combinedNames);

        return view('layouts.rincian.create', [
            'tittle' => 'Tambah Data Rincian Biaya Perjalan Dinas',
            'sppd' => $sppd,
            'pegawai' => $combinedNames,
            'biayaHarian' => AcuanBiaya::select('tingkat_jabatan_struktural', 'biaya_harian')->get(),
            'biayaInap' => BiayaPenginapan::select('tingkatan_jabatan', 'biaya')->get(),
            'biayaBbm' => BiayaBbm::select('kota_tujuan', 'liter', 'biaya')->get(),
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
            'nama' => 'required',
            'no_rek' => 'nullable|string|max:25',
            'kode_rek_kegiatan' => 'required|string|max:255',
            'gol_perjalanan_dinas' => 'required|string|max:255',
            'uang_harian' => 'required',
            'selama_hari' => 'required|integer',
            'total_uang_harian' => 'required',
            'tingkat_jabatan' => 'required',
            'uang_malam' => 'required',
            'malam_inap' => 'required',
            'total_inap' => 'required',
            'tujuan' => 'required|string|max:255',
            'literasi' => 'required|string|max:255',
            'biaya_bbm' => 'required',
            'jumlah' => 'required',
        ]);

        RincianBiaya::create($validatedData + ['sppd_id' => $sppd->id]);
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

        //mengabungkan data diperintah dan pengikut berdasarkan sppd
        $combinedNames = [];
        foreach ($sppd->diperintahs as $diperintah) {
            $combinedNames[] = $diperintah->nama_diperintah;
        }
        foreach ($sppd->pengikuts as $pengikut) {
            $combinedNames[] = $pengikut->nama_pengikut;
        }
        $combinedNames = array_unique($combinedNames);

        return view('layouts.rincian.edit', [
            'tittle' => 'Edit Data Rincian Biaya Perjalanan Dinas',
            'sppd' => $sppd,
            'rincian' => $rincianBiaya,
            'pegawai' => $combinedNames,
            'biayaHarian' => AcuanBiaya::select('tingkat_jabatan_struktural', 'biaya_harian')->get(),
            'biayaInap' => BiayaPenginapan::select('tingkatan_jabatan', 'biaya')->get(),
            'biayaBbm' => BiayaBbm::select('kota_tujuan', 'liter', 'biaya')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\RincianBiaya  $rincianBiaya
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Sppd $sppd, RincianBiaya $rincianBiaya)
    {
        //validasi data
        $validatedData = $request->validate([
            'nama' => 'required',
            'no_rek' => 'nullable|string|max:25',
            'kode_rek_kegiatan' => 'required|string|max:255',
            'gol_perjalanan_dinas' => 'required|string|max:255',
            'uang_harian' => 'required',
            'selama_hari' => 'required|integer',
            'total_uang_harian' => 'required',
            'tingkat_jabatan' => 'required',
            'uang_malam' => 'required',
            'malam_inap' => 'required',
            'total_inap' => 'required',
            'tujuan' => 'required|string|max:255',
            'literasi' => 'required|string|max:255',
            'biaya_bbm' => 'required',
            'jumlah' => 'required',
        ]);

        //update data
        $rincianBiaya->update($validatedData);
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

        return to_route('sppd.rincian_biaya.index', $sppd)->with('success', 'Data Rincian Biaya Perjalanan Dinas berhasil dihapus!');
    }
}
