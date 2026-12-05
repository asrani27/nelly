<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        $rolePelanggan = Role::firstOrCreate(['nama_role' => 'pelanggan']);
        $roleAdmin = Role::firstOrCreate(['nama_role' => 'admin']);
        $roleManager = Role::firstOrCreate(['nama_role' => 'manager']);

        // Admin User
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'id_role' => $roleAdmin->id_role,
                'nama_lengkap' => 'Admin Kasir Toko',
                'email' => 'admin@sarirasa.com',
                'password' => Hash::make('password'),
                'telepon' => '081234567890',
                'alamat' => 'Toko Kue Sari Rasa, Jl. Ahmad Yani Km. 21, Landasan Ulin Utara, Banjarbaru',
            ]
        );

        // Manager / Owner User
        User::firstOrCreate(
            ['username' => 'manager'],
            [
                'id_role' => $roleManager->id_role,
                'nama_lengkap' => 'H. Agus Santoso, S.E. (Owner)',
                'email' => 'manager@sarirasa.com',
                'password' => Hash::make('password'),
                'telepon' => '081298765432',
                'alamat' => 'Komp. Citra Graha Blok B No. 3, Landasan Ulin Utara, Banjarbaru',
            ]
        );

        // Customers
        $customers = [
            [
                'username' => 'pelanggan',
                'nama_lengkap' => 'Rina Agustina',
                'email' => 'pelanggan@gmail.com',
                'password' => Hash::make('password'),
                'telepon' => '085211223344',
                'alamat' => 'Jl. Golf No. 12 RT. 03 RW. 02, Kel. Landasan Ulin Utara, Banjarbaru',
            ],
            [
                'username' => 'ahmad',
                'nama_lengkap' => 'Ahmad Fauzi',
                'email' => 'ahmad@gmail.com',
                'password' => Hash::make('password'),
                'telepon' => '081344556677',
                'alamat' => 'Jl. Trikora Komp. Griya Asri Blok C-05, Banjarbaru',
            ],
            [
                'username' => 'siti',
                'nama_lengkap' => 'Siti Nurhaliza',
                'email' => 'siti@gmail.com',
                'password' => Hash::make('password'),
                'telepon' => '087812348899',
                'alamat' => 'Jl. Mentaos Raya No. 45, Banjarbaru Utara',
            ],
            [
                'username' => 'budi',
                'nama_lengkap' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'password' => Hash::make('password'),
                'telepon' => '082199887766',
                'alamat' => 'Jl. Ahmad Yani Km. 28, Landasan Ulin Timur, Banjarbaru',
            ],
        ];

        foreach ($customers as $c) {
            User::firstOrCreate(
                ['username' => $c['username']],
                array_merge($c, ['id_role' => $rolePelanggan->id_role])
            );
        }
    }
}
