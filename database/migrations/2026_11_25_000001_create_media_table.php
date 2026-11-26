<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();          // judul tidak boleh duplikat
            $table->enum('type', ['movie', 'song']);     // pengganti class Movie / Song di Modul 3
            $table->string('genre');
            $table->unsignedSmallInteger('year');
            $table->string('creator');                   // sutradara (movie) / artis (song)
            $table->unsignedInteger('duration_seconds'); // movie: menit x 60, song: detik
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
