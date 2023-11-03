<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DasarHukumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //data pertama
        DB::table('dasar_hukums')->insert([
            'dasar_hukum' => 'Peraturan Daerah Kabupaten Muara Enim Nomor 3 Tahun 2021 tentang Anggaran Pendapatan dan Belanja Daerah Tahun Anggaran 2022 (Lembaran Daerah Kabupaten Muara Enim Tahun 2021 Nomor 3).',
        ]);

        //data kedua
        DB::table('dasar_hukums')->insert([
            'dasar_hukum' => 'Peraturan Bupati Muara Enim Nomor 32 Tahun 2021 tentan Penjabaran Anggaran Pendapatan dan Belanja Daerah Tahun Anggaran 2022 (Berita Daerah Kabupaten Muara Enim Tahun 2021 Nomor 32).',
        ]);

        //data kedua
        DB::table('dasar_hukums')->insert([
            'dasar_hukum' => 'Keputusan Bupati Muara Enim Nomor : 606/KTPS/BPKAD/2021 tentang Perubahan Atas Keputusan Pedoman Perjalanan Dinas Bagi Bupati, Wakil Bupati, Aparatur Sipil Negara, Pegawai Tidak Tetap dan Pihak Lain di lingkungan Pemerintah Kabupaten Muara Enim.',
        ]);
    }
}
