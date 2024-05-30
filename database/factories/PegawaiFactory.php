<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pegawai>
 */
class PegawaiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'nip' => $this->faker->randomNumber(9, true),
            'nama' => $this->faker->name(),
            'pangkat_gol' => $this->faker->sentence(5),
            'jab_nama_jabatan' => $this->faker->sentence(5),
            'alamat' => $this->faker->sentence(5),
            'no_hp'    => $this->faker->numberBetween(1, 10),
            'divisi_id'    => $this->faker->numberBetween(1, 3),
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}
