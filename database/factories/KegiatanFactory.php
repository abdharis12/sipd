<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kegiatan>
 */
class KegiatanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            //
            'kode_rek' => $this->faker->randomNumber(9, true),
            'nama_kegiatan' => $this->faker->name(),
            'pegawai_nama' => \App\Models\Pegawai::factory()->create()->nama,
            'pegawai_jab_nama_jabatan' => \App\Models\Pegawai::factory()->create()->jab_nama_jabatan,
            'ben_pegawai_nama' => \App\Models\Pegawai::factory()->create()->nama,
            'ben_pegawai_jab_nama_jabatan' => \App\Models\Pegawai::factory()->create()->jab_nama_jabatan,
            'jumlah' => rand(1000000, 20000000),
            'ket' => $this->faker->sentence(1),
        ];
    }
}
