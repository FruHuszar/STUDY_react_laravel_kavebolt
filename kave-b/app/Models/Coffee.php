<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'stock_grams'])]

class Coffee extends Model
{
    /** @use HasFactory<\Database\Factories\CoffeeFactory> */
    use HasFactory;

    public function brewLogs()
    {
        return $this->hasMany(Brew_log::class, 'coffee_id');
    }

    public function inventoryAudits()
    {
        return $this->hasMany(Inventory_audit::class, 'coffee_id');
    }
}
