<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Database\Seeders\GolonganSeeder;
use Database\Seeders\JabatanSeeder;
use Database\Seeders\PegawaiSeeder;
use Database\Seeders\KegiatanSeeder;
use Database\Seeders\DivisiSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        $this->call([

            GolonganSeeder::class,
            JabatanSeeder::class,
            PegawaiSeeder::class,
            KegiatanSeeder::class,
            DasarHukumSeeder::class,
            DivisiSeeder::class,
            BiayaBbmSeeder::class,
            BiayaPenginapanSeeder::class,
            TransportasiSeeder::class,
            BiayaHarianSeeder::class,
            RoleSeeder::class,
            // UserSeeder::class,
        ]);
    }
}
