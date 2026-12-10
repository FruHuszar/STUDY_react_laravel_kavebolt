<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['coffee_id', 'change_grams', 'balance_after_grams'])]

class Inventory_audit extends Model
{

    /** @use HasFactory<\Database\Factories\InventoryAuditFactory> */
    use HasFactory;
    
    public function coffee(): BelongsTo 
    {
        return $this->belongsTo(Coffee::class);
    }
}
