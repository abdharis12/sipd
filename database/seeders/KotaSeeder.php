<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kotaIndonesia = [
            "Jakarta", "Bogor", "Surabaya", "Bandung", "Medan",
            "Semarang", "Palembang", "Makassar", "Yogyakarta", "Denpasar",
            "Malang", "Balikpapan", "Pekanbaru", "Banjarmasin", "Padang",
            "Samarinda", "Manado", "Pontianak", "Batam", "Jayapura",
            "Kendari", "Mataram", "Ambon", "Kupang", "Ternate", "Bali", "Lombok", "Madiun", "Pangkalpinang",
        ];

        foreach ($kotaIndonesia as $kota) {
            DB::table('kotas')->insert([
                'kota' => $kota,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
