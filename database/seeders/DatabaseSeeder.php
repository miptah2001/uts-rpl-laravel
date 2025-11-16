<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
     \App\Models\Kategori::factory(5)->create();
    \App\Models\Penerbit::factory(5)->create();
        Buku::factory()->count(50)->create();

       User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        ]);
        
         User::factory()->create([
            'name' => 'Miptahudin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
        ]);
    }
}
