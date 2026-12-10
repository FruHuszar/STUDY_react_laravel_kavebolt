<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Új manga: nő a megfelelő számláló
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_mangas_after_insert
AFTER INSERT ON mangas
FOR EACH ROW
BEGIN
    UPDATE genres
    SET to_read_count = to_read_count + (NEW.is_read = 0),
        read_count = read_count + (NEW.is_read = 1)
    WHERE id = NEW.genre_id;
END
SQL);

        // Módosítás: a régit levonjuk, az újat hozzáadjuk
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_mangas_after_update
AFTER UPDATE OF is_read, genre_id ON mangas
FOR EACH ROW
BEGIN
    UPDATE genres
    SET to_read_count = to_read_count - (OLD.is_read = 0),
        read_count = read_count - (OLD.is_read = 1)
    WHERE id = OLD.genre_id;

    UPDATE genres
    SET to_read_count = to_read_count + (NEW.is_read = 0),
        read_count = read_count + (NEW.is_read = 1)
    WHERE id = NEW.genre_id;
END
SQL);

        // Törlés: csökken a megfelelő számláló
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_mangas_after_delete
AFTER DELETE ON mangas
FOR EACH ROW
BEGIN
    UPDATE genres
    SET to_read_count = to_read_count - (OLD.is_read = 0),
        read_count = read_count - (OLD.is_read = 1)
    WHERE id = OLD.genre_id;
END
SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_mangas_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_mangas_after_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_mangas_after_delete');
    }
};