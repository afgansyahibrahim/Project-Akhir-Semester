<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $dataNewAdmin = [
            'nik' => '9876543210',
            'name' => 'Admin',
            'jeniskelamin' => 'Laki-laki',
            'alamat' => 'Jl. Indonesia Raya',
            'nomertelepon' => '081234567890',
            'role' => 'admin',
            'email' => 'afganibrahim@gmail.com',
            'password' => bcrypt('admin123'),
        ];
        User::create($dataNewAdmin);
    }
}
