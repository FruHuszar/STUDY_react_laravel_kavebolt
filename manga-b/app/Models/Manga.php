<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['genre_id', 'title', 'author', 'image_url', 'is_read', 'is_favorite', 'rating'])]

class Manga extends Model
{

    protected $attributes = [
        'is_read' => false,
        'is_favorite' => false,
    ];
    
    /** @use HasFactory<\Database\Factories\MangaFactory> */
    use HasFactory;

    public function genres(): BelongsTo 
    {
        return $this->belongsTo(Genre::class);
    }
}
