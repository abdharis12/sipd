<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KegiatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //data pertama
        DB::table('kegiatans')->insert([
            'kode_rek' => '23.456.7810',
            'nama_kegiatan' => 'Pengembangan aplikasi berbasis web',
            'pegawai_nama' => 'Anggun Purwaningsih, S.Kom',
            'pegawai_jab_nama_jabatan' => 'Staf Kasubbid I',
            'ben_pegawai_nama' => 'Abdul Haris, S.Kom',
            'ben_pegawai_jab_nama_jabatan' => 'Kepala Bidang II Pendapatan Daerah',
            'jumlah' => '20000000',
            'ket' => 'tidak ada keterangan',
            'created_at' => Carbon::now()->format('Y-m-d')
        ]);

        //data kedua
        DB::table('kegiatans')->insert([
            'kode_rek' => '5.210.525.559.65.58',
            'nama_kegiatan' => 'Sosialisasi PPh dan Pajak Daerah',
            'pegawai_nama' => 'Ryan Datu Amas, S.Ikom',
            'pegawai_jab_nama_jabatan' => 'Kasubbid I',
            'ben_pegawai_nama' => 'Abdul Haris, S.Kom',
            'ben_pegawai_jab_nama_jabatan' => 'Kepala Bidang II Pendapatan Daerah',
            'jumlah' => '50000000',
            'ket' => 'tidak ada keterangan',
            'created_at' => Carbon::now()->format('Y-m-d')
        ]);
    }
}
