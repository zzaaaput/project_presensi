<?php

namespace Database\Factories;

use App\Models\Karyawan;
use App\Models\User;
use App\Models\Perusahaan;
use Illuminate\Database\Eloquent\Factories\Factory;

class KaryawanFactory extends Factory
{
    protected $model = Karyawan::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'perusahaan_id' => Perusahaan::factory(),
            'nama' => $this->faker->name(),
            'alamat' => $this->faker->address(),
            'nip' => $this->faker->unique()->numerify('NIP#####'),
            'tanggal_lahir' => $this->faker->date(),
            'jenis_kelamin' => $this->faker->randomElement(['l', 'p']),
        ];
    }
}