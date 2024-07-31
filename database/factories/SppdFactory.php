<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sppd>
 */
class SppdFactory extends Factory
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
            'no_sppd' => rand(1, 4),
            'memerintah_pegawai_nama' => \App\Models\Pegawai::factory()->create()->jab_nama_jabatan,
            'tingkat_perjalanan_dinas' => collect(['A', 'B', 'D'])->random(),
            'maksud' => $this->faker->sentence(5),
            'kendaraan' => $this->faker->sentence(5),
            'tempat_berangkat' => $this->faker->sentence(5),
            'tempat_tujuan' => $this->faker->sentence(5),
            'lama_perjalanan' => $this->faker->numberBetween(1, 10),
            'tgl_berangkat' => $this->faker->date(),
            'tgl_kembali' => $this->faker->date(),
            'kegiatan_kode_rek' => \App\Models\Kegiatan::factory()->create()->kode_rek,
            'tgl_surat' => $this->faker->date(),
            'ket' => $this->faker->sentence(2),
            'divisi_id' => \App\Models\Divisi::factory()->create()->id,
        ];
    }
}
