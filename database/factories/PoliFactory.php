<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Poli>
 */
class PoliFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama'         => $this-> faker -> randomElement(['Anak', 'Gigi', 'Umum', 'Mata', 'Bedah Umum', 'THT', 'Penyakit Dalam', 'Saraf', 'Orthopedi', 'Kulit dan Kelamin', 'Kebidanan dan Kandungan']),
            'biaya'        => $this-> faker -> numberBetween(50000, 250000) * 2,
            'keterangan'   => $this-> faker -> optional()->sentence(),
        ];
    }
}
