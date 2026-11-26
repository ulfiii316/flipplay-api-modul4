<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $alice = User::create([
            'name' => 'Alice',
            'email' => 'alice@flipplay.test',
            'password' => 'password', // otomatis di-hash oleh cast 'hashed' di model User
        ]);

        User::create([
            'name' => 'Bob',
            'email' => 'bob@flipplay.test',
            'password' => 'password',
        ]);

        // Koleksi awal Alice (sama seperti skenario di Modul 3)
        $alice->media()->attach(
            Media::whereIn('title', ['Interstellar', 'Lathi'])->pluck('id')
        );
    }
}
