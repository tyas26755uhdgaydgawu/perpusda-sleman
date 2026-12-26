<?php

namespace App\Models;

use Database\Factories\GenreFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    /** @use HasFactory<GenreFactory> */
    use HasFactory;

    public function bukus()
    {
        return $this->hasMany(Buku::class);
    }
}