<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['coffee_id', 'dose_grams'])]

class Brew_log extends Model
{
    /** @use HasFactory<\Database\Factories\BrewLogFactory> */
    use HasFactory;

    public function coffee(): BelongsTo 
    {
        return $this->belongsTo(Coffee::class);
    }
}
