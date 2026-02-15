<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        \App\Models\Review::create([
        'author_name' => 'Андрей С.',
        'rating' => 5,
        'text' => 'Все супер, очень удобная интеграция!',
        'review_id' => 'y1',
        'published_at' => now(),
]);

\App\Models\Review::create([
    'author_name' => 'Елена М.',
    'rating' => 4,
    'text' => 'Хорошо работает, но жду обновлений.',
    'review_id' => 'y2',
    'published_at' => now()->subDay(),
]);
    }
}
