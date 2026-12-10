<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Manga;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seinen = Genre::create([
            'name' => 'Seinen',
        ]);

        $drama = Genre::create([
            'name' => 'Dráma',
        ]);

        $sliceOfLife = Genre::create([
            'name' => 'Mindennapok (Slice of Life)',
        ]);

        Manga::create([
            'genre_id' => $seinen->id,
            'title' => 'Oyasumi Punpun',
            'author' => 'Inio Asano',
            'image_url' => 'https://m.media-amazon.com/images/I/61VnVybND4L._SY445_SX342_FMwebp_.jpg',
            'is_read' => false,
            'is_favorite' => false,
            'rating' => 5,
        ]);

        Manga::create([
            'genre_id' => $seinen->id,
            'title' => 'The Climber',
            'author' => 'Shin-ichi Sakamoto',
            'image_url' => 'https://i.pinimg.com/736x/6c/78/15/6c781500600f0e9f24a2b1f526322500.jpg',
            'is_read' => false,
            'is_favorite' => false,
            'rating' => null,
        ]);

        Manga::create([
            'genre_id' => $sliceOfLife->id,
            'title' => 'A Home Far Away',
            'author' => 'Jiro Taniguchi',
            'image_url' => 'https://imgv2-2-f.scribdassets.com/img/document/875313001/original/9717e3896e/1?v=1',
            'is_read' => false,
            'is_favorite' => false,
            'rating' => 4,
        ]);

        Manga::create([
            'genre_id' => $drama->id,
            'title' => 'Goodbye, Eri',
            'author' => 'Tatsuki Fujimoto',
            'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSgZWIur6zoPJSkhzABt0P0xP02N1geFO8ArC11X2Vf1w&s=10',
            'is_read' => false,
            'is_favorite' => false,
            'rating' => 5,
        ]);

        Manga::create([
            'genre_id' => $sliceOfLife->id,
            'title' => 'She and Her Cat',
            'author' => 'Makoto Shinkai',
            'image_url' => 'https://assets.moly.hu/system/covers/big/covers_447833.jpg',
            'is_read' => false,
            'is_favorite' => false,
            'rating' => null,
        ]);
    }
}