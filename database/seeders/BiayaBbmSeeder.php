<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiayaBbmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('biaya_bbms')->insert([
            'kota_tujuan' => 'Palembang',
            'liter' => '57 Liter',
            'Jenis_bbm' => 'Pertalite',
            'harga_bbm' => '10000',
            'biaya' => '570000',
        ]);
    }
}
