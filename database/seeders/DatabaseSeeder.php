<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'amin',
            'email' => 'admin@1.com', // pakai email valid
            'password' => Hash::make('11111111'), // password sudah di-hash
        ]);
    }
}
