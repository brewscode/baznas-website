<?php

namespace App\Models;

use Coderflex\Laravisit\Concerns\CanVisit;
use Coderflex\Laravisit\Concerns\HasVisits;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Stevebauman\Purify\Facades\Purify;

class Post extends Model implements CanVisit
{
    use HasFactory;
    use HasVisits;

    protected $fillable = [
        'author_id',
        'post_type',
        'title',
        'meta_title',
        'slug',
        'thumbnail',
        'summary',
        'body',
        'is_active',
    ];

    public function getBodyAttribute($value)
    {
        return  Purify::clean(html_entity_decode($value));
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id', 'id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'post_category')->withTimestamps();
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'post_tag')->withTimestamps();
    }
}
