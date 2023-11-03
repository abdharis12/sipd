<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //data pertama
        DB::table('jabatans')->insert([
            'nama_jabatan' => 'Kepala Badan Pendapatan Daerah',
            'kode_jabatan' => 'KBN',
            'level' => 'Level 1 (Kaban)',
            'atasan' => 'Kepala Daerah'
        ]);

        DB::table('jabatans')->insert([
            'nama_jabatan' => 'Sekretaris Pendapatan Daerah',
            'kode_jabatan' => 'SKT',
            'level' => 'Level 2 (Sekretaris)',
            'atasan' => 'Kepala Badan Pendapatan Daerah'
        ]);

        DB::table('jabatans')->insert([
            'nama_jabatan' => 'Kepala Bidang Pendapatan Daerah',
            'kode_jabatan' => 'KB',
            'level' => 'Level 3 (Kabid)',
            'atasan' => 'Kepala Badan Pendapatan Daerah'
        ]);

        //data kedua
        DB::table('jabatans')->insert([
            'nama_jabatan' => 'Kasubbid I',
            'kode_jabatan' => 'KSB I',
            'level' => 'Level 4 (Kasubbid)',
            'atasan' => 'Kepala Bidang I'
        ]);

        //data pertama
        DB::table('jabatans')->insert([
            'nama_jabatan' => 'Staf Kasubbid I',
            'kode_jabatan' => 'SKSB I',
            'level' => 'Level 5 (Staff)',
            'atasan' => 'Kepala Subbindang I'
        ]);

    }
}
