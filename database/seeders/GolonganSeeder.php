<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GolonganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //data pertama
        DB::table('golongans')->insert([
            'golongan' => 'IV / b',
            'nama_golongan' => 'Pembina Tingkat I',
            'uraian' => 'Kepala Badan Pendapatan Daerah',
            'updated_at' => now(),
            'created_at' => now()
        ]);

        //data pertama
        DB::table('golongans')->insert([
            'golongan' => 'IV / a',
            'nama_golongan' => 'Pembina',
            'uraian' => 'Sekretaris Pendapatan Daerah',
            'updated_at' => now(),
            'created_at' => now()
        ]);

        //data pertama
        DB::table('golongans')->insert([
            'golongan' => 'III / d',
            'nama_golongan' => 'Penata Tingkat I',
            'uraian' => 'Kepala Bidang Pendapatan Daerah',
            'updated_at' => now(),
            'created_at' => now()
        ]);
        
        //data pertama
        DB::table('golongans')->insert([
            'golongan' => 'III / c',
            'nama_golongan' => 'Penata',
            'uraian' => 'Kasubbid',
            'updated_at' => now(),
            'created_at' => now()
        ]);

        //data pertama
        DB::table('golongans')->insert([
            'golongan' => 'III / b',
            'nama_golongan' => 'Penata Muda Tingkat I',
            'uraian' => 'Kasubbid',
            'updated_at' => now(),
            'created_at' => now()
        ]);

        //data kedua
        DB::table('golongans')->insert([
            'golongan' => 'III / a',
            'nama_golongan' => 'Penata Muda',
            'uraian' => 'Staf',
            'updated_at' => now(),
            'created_at' => now()
        ]);
    }
}
