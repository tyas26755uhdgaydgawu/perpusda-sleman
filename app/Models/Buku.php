<?php

namespace App\Models;

use Database\Factories\BukuFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['judul', 'harga', 'deskripsi', 'genre_id', 'gambar_cover'])]
class Buku extends Model
{
    /** @use HasFactory<BukuFactory> */
    use HasFactory;

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Genre::class);
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->gambar_cover) {
            return null;
        }

        $path = ltrim($this->gambar_cover, '/');

        if (! Storage::disk('public')->exists($path)) {
            return null;
        }

        return asset('storage/' . $path);
    }
}