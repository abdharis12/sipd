<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiayaHarianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('acuan_biayas')->insert([
            'tingkat_jabatan_struktural' => 'C1',
            'biaya_harian' => 825000,
        ]);

        DB::table('acuan_biayas')->insert([
            'tingkat_jabatan_struktural' => 'C2',
            'biaya_harian' => 675000,
        ]);
    }
}
