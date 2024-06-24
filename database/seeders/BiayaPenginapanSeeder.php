<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiayaPenginapanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('biaya_penginapans')->insert([
            'tingkatan_jabatan' => 'Esselon III',
            'biaya' => '255000',
        ]);

        DB::table('biaya_penginapans')->insert([
            'tingkatan_jabatan' => 'Esselon IV',
            'biaya' => '240000',
        ]);

        DB::table('biaya_penginapans')->insert([
            'tingkatan_jabatan' => 'Gol III',
            'biaya' => '240000',
        ]);
    }
}
