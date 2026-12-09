<?php

namespace Database\Factories;

use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pegawai>
 */
class PegawaiFactory extends Factory
{
    protected $model = Pegawai::class;

    /**
     * Define the model's default state.
     *
     * @return array{
     *     kode_pegawai: string,
     *     nama_pegawai: string,
     *     jabatan: string,
     *     telepon: string,
     *     alamat: string,
     *     tgl_masuk: string,
     *     status: string
     * }
     */
    public function definition(): array
    {
        return [
            'kode_pegawai' => 'PGW-'.fake()->unique()->numerify('####'),
            'nama_pegawai' => fake()->name(),
            'jabatan' => fake()->randomElement([
                'Kepala Produksi & Baker',
                'Baker Donat & Roti',
                'Dekorator Cake & Tart',
                'Kasir & Admin Toko',
                'Staf Pengemasan',
                'Kurir Pengiriman',
            ]),
            'telepon' => '0812-'.fake()->numerify('####-####'),
            'alamat' => fake()->address(),
            'tgl_masuk' => fake()->date('Y-m-d', 'now'),
            'status' => 'aktif',
        ];
    }

    /**
     * Indicate that the employee is inactive.
     */
    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'nonaktif',
        ]);
    }
}
