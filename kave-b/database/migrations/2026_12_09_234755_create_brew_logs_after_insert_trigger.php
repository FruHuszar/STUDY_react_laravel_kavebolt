<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_brew_logs_after_insert
AFTER INSERT ON brew_logs
FOR EACH ROW
BEGIN
    UPDATE coffees
    SET stock_grams = stock_grams - NEW.dose_grams
    WHERE id = NEW.coffee_id;

    INSERT INTO inventory_audits (
        coffee_id,
        change_grams,
        balance_after_grams,
        created_at
    )
    SELECT
        NEW.coffee_id,
        -NEW.dose_grams,
        stock_grams,
        CURRENT_TIMESTAMP
    FROM coffees
    WHERE id = NEW.coffee_id;
END
SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_brew_logs_after_insert');
    }
};