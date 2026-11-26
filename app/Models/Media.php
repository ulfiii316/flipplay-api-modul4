<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'title', 'type', 'genre', 'year', 'creator', 'duration_seconds',
    ];

    protected $casts = [
        'year' => 'integer',
        'duration_seconds' => 'integer',
    ];

    /**
     * Relasi many-to-many: satu Media dikoleksi oleh banyak User.
     */
    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * Query scope: cari berdasarkan judul (sebagian kata, tidak case-sensitive).
     */
    public function scopeSearch($query, ?string $keyword)
    {
        return $query->when($keyword, fn ($q) => $q->where('title', 'like', "%{$keyword}%"));
    }
}
