<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'cover_image',
    ];

    public function images()
    {
        return $this->hasMany(AlbumImage::class);
    }
}
