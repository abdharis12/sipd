<?php

namespace App\Http\Controllers;


use App\Models\Pegawai;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use SebastianBergmann\CodeCoverage\Report\Xml\Totals;

class KegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // penjumlahan data berdasarkan kelompok tertentu
        $totals = DB::table('rincian_biayas')
            ->select('kode_rek_kegiatan', DB::raw('SUM(total_uang_harian) as total_uang_harian'))
            ->groupBy('kode_rek_kegiatan')
            ->get();

        // Memformat total_uang_harian sebelum ditampilkan
        foreach ($totals as $total) {
            $total->total_uang_harian;
        }

        //menampilkan data kegiatan
        return view('layouts.kegiatan', [
            'kegiatan' => Kegiatan::with(['sppds:id,kegiatan_kode_rek', 'sppds.rincian:sppd_id,kode_rek_kegiatan,total_uang_harian'])->get(),
            'var_pegawai' => Pegawai::select('id', 'nama', 'jab_nama_jabatan')->get(),
            'totals' => $totals,
            'tittle' => 'Data Anggaran Kegiatan'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //menambahkan data kegiatan
        return view('layouts.kegiatan.create', [
            'kegiatan' => Kegiatan::get(),
            'var_pegawai' => Pegawai::select('id', 'nama', 'jab_nama_jabatan')->get(),
            'tittle' => 'Tambah Data Kegiatan'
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
        //memasukan data kedalam tabel kegiatan
        $validatedData = $request->validate([
            'kode_rek' => 'required|max:30|unique:kegiatans',
            'nama_kegiatan' => 'required|max:255|unique:kegiatans',
            'pegawai_nama' => 'required',
            'pegawai_jab_nama_jabatan' => 'required',
            'ben_pegawai_nama' => 'required',
            'ben_pegawai_jab_nama_jabatan' => 'required',
            'jumlah' => '',
            'ket' => 'required'
        ]);
        // limit keterangan
        // $validatedData['ket'] = Str::limit(strip_tags($request->ket), 10);

        // memasukan data ke dalam tabel
        Kegiatan::create($validatedData);
        return redirect()
            ->route('kegiatan.index')
            ->with('success', 'Data kegiatan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Kegiatan  $kegiatan
     * @return \Illuminate\Http\Response
     */
    public function show(Kegiatan $kegiatan)
    {
        //redirect data ke 404 jika function tidak kita gunakan
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Kegiatan  $kegiatan
     * @return \Illuminate\Http\Response
     */
    public function edit(Kegiatan $kegiatan)
    {
        //edit data
        return view('layouts.kegiatan.edit', [
            'dataKegiatan' => $kegiatan,
            'kegiatan' => Kegiatan::all(),
            'pegawais' => Pegawai::select('id', 'nama', 'jab_nama_jabatan')->get(),
            'tittle' => 'Edit Data Kegiatan'
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //masukan data ke dalam database
        $validatedData = $request->validate([
            'kode_rek' => 'required|max:30',
            'nama_kegiatan' => 'required|max:255',
            'pegawai_nama' => 'required',
            'pegawai_jab_nama_jabatan' => 'required',
            'jumlah' => '',
            'ket' => 'required'
        ]);

        Kegiatan::where('id', $id)
            ->update($validatedData);

        return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //hapus data
        Kegiatan::destroy($id);
        return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil dihapus!');
    }
}
