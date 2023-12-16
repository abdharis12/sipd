<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //data pertama
        DB::table('divisis')->insert([
            'nama_bidang' => 'Pengendalian dan Operasional Pajak Daerah',
            'kode_bidang' => 'Bidang-I',
            'updated_at' => now(),
            'created_at' => now()
        ]);

        //data dua
        DB::table('divisis')->insert([
            'nama_bidang' => 'Pendaftaran dan Pendataan Pajak Daerah',
            'kode_bidang' => 'Bidang-II',
            'updated_at' => now(),
            'created_at' => now()
        ]);

         //data dua
         DB::table('divisis')->insert([
            'nama_bidang' => 'Pengelolaan, Penetapan dan Pengawasan Pajak Daerah',
            'kode_bidang' => 'Bidang-III',
            'updated_at' => now(),
            'created_at' => now()
        ]);
    }
}
