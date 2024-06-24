<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransportasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('acuan_transportasis')->insert([
            [
                'jenis_transportasi' => 'Transportasi Udara',
                'nama_transportasi' => 'Pesawat',
                'kota_tujuan' => 'Jakarta',
                'biaya_transportasi' => 1000000,
            ],
        ]);

        DB::table('acuan_transportasis')->insert([
            [
                'jenis_transportasi' => 'Transportasi Udara',
                'nama_transportasi' => 'Pesawat',
                'kota_tujuan' => 'Bandung',
                'biaya_transportasi' => 1500000,
            ],
        ]);

        DB::table('acuan_transportasis')->insert([
            [
                'jenis_transportasi' => 'Transportasi Darat',
                'nama_transportasi' => 'Kereta Api',
                'kota_tujuan' => 'Palembang',
                'biaya_transportasi' => 200000,
            ],
        ]);
    }
}
