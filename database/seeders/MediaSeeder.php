<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    // Data yang sama dengan index.php di Modul 3 (durasi movie: menit x 60)
    public function run(): void
    {
        $data = [
            ['title' => 'Interstellar', 'type' => 'movie', 'genre' => 'Sci-Fi', 'year' => 2014, 'creator' => 'Christopher Nolan', 'duration_seconds' => 169 * 60],
            ['title' => 'Spirited Away', 'type' => 'movie', 'genre' => 'Animation', 'year' => 2001, 'creator' => 'Hayao Miyazaki', 'duration_seconds' => 125 * 60],
            ['title' => 'Bohemian Rhapsody', 'type' => 'song', 'genre' => 'Rock', 'year' => 1975, 'creator' => 'Queen', 'duration_seconds' => 354],
            ['title' => 'Lathi', 'type' => 'song', 'genre' => 'Pop', 'year' => 2020, 'creator' => 'Weird Genius', 'duration_seconds' => 215],
        ];

        foreach ($data as $item) {
            Media::create($item);
        }
    }
}
