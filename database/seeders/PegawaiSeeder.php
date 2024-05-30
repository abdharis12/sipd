<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //data pertama
        DB::table('pegawais')->insert([
            'nip' => '1234524910',
            'nama' => 'Feri Sonevel, S.E',
            'pangkat_gol' => 'Pembina Tingkat I - IV/b',
            'jab_nama_jabatan' => 'Kepala Badan Pendapatan Daerah',
            'alamat' => 'Jl Tjik Agoes',
            'no_hp' => '16656910',
            'email' => 'kaban@gmail.com',
            'divisi_id' => '1'
        ]);

        DB::table('pegawais')->insert([
            'nip' => '    12345678910',
            'nama' => 'Suhardi, S.E',
            'pangkat_gol' => 'Pembina - IV/a',
            'jab_nama_jabatan' => 'Sekretaris Pendapatan Daerah',
            'alamat' => 'Jl Tjik Agoes',
            'no_hp' => '166568910',
            'email' => 'sekban@gmail.com',
            'divisi_id' => '3'
        ]);

        DB::table('pegawais')->insert([
            'nip' => '14545555910',
            'nama' => 'Ryan Datu Amas, S.Ikom',
            'pangkat_gol' => 'Pembina - IV/a',
            'jab_nama_jabatan' => 'Kepala Bidang II Pendapatan Daerah',
            'alamat' => 'Jl Tjik Agoes',
            'no_hp' => '166576910',
            'email' => 'kabid@gmail.com',
            'divisi_id' => '3'
        ]);

        //data pertama
        DB::table('pegawais')->insert([
            'nip' => '123456784910',
            'nama' => 'Anggun Purwaningsih, S.Kom',
            'pangkat_gol' => 'Penata Muda - III/a',
            'jab_nama_jabatan' => 'Staf Kasubbid I',
            'alamat' => 'Jl Tjik Agoes',
            'no_hp' => '123456910',
            'email' => 'anggun@gmail.com',
            'divisi_id' => '2'
        ]);

        DB::table('pegawais')->insert([
            'nip' => '12345633789',
            'nama' => 'Abdul Haris, S.Kom',
            'pangkat_gol' => 'Penata Muda Tingkat I - III/b',
            'jab_nama_jabatan' => 'Kasubbid I',
            'alamat' => 'Jl Tjik Agoes',
            'no_hp' => '12345678910',
            'email' => 'haris@gmail.com',
            'divisi_id' => '2'
        ]);
    }
}
