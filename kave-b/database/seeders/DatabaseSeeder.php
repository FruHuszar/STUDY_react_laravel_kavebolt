<?php

namespace Database\Seeders;

use App\Models\Brew_log;
use App\Models\Coffee;
use App\Models\Inventory_audit;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $blondeEspresso = Coffee::create([
            'name' => 'Blonde Espresso Roast (100% Arabica)',
            'stock_grams' => 450,
        ]);

        $verandaBlend = Coffee::create([
            'name' => 'Veranda Blend (világos pörkölés)',
            'stock_grams' => 500,
        ]);

        $pikePlace = Coffee::create([
            'name' => 'Pike Place Roast (közepes pörkölés)',
            'stock_grams' => 1000,
        ]);

        $brazilArabica = Coffee::create([
            'name' => 'Brazil Single Origin 100% Arabica',
            'stock_grams' => 1000,
        ]);

        $colombiaSingle = Coffee::create([
            'name' => 'Colombia Single Origin (közepes pörkölés)',
            'stock_grams' => 450,
        ]);

        $cremaGold = Coffee::create([
            'name' => 'Crema e Aroma (Arabica-Robusta keverék)',
            'stock_grams' => 1000,
        ]);

        // Kezdeti főzések a trigger és az inventory_audit teszteléséhez
        Brew_log::create([
            'coffee_id' => $blondeEspresso->id,
            'dose_grams' => 18,
        ]);

        Brew_log::create([
            'coffee_id' => $verandaBlend->id,
            'dose_grams' => 16,
        ]);

        Brew_log::create([
            'coffee_id' => $brazilArabica->id,
            'dose_grams' => 20,
        ]);

        Brew_log::create([
            'coffee_id' => $cremaGold->id,
            'dose_grams' => 36,
        ]);

        $this->command->info(
            'Kávék: ' . Coffee::count() .
            ' | Főzések: ' . Brew_log::count() .
            ' | Audit sorok: ' . Inventory_audit::count()
        );
    }
}