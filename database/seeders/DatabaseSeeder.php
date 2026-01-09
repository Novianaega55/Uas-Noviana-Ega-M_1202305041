<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mahasiswa;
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

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);

        Mahasiswa::create([
            'nama' => 'John Doe',
            'nim' => '123456',
            'jurusan' => 'Teknik Informatika'
        ]);

        Mahasiswa::create([
            'nama' => 'Jane Smith',
            'nim' => '123457',
            'jurusan' => 'Sistem Informasi'
        ]);
    }
}
