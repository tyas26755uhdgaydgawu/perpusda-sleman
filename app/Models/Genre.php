<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    public function bukus()
    {
        return $this->hasMany(Buku::class);
    }
}