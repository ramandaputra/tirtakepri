<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Support\ArticleDefaults;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Seed initial public news articles for Tirta Kepri.
     */
    public function run(): void
    {
        foreach (ArticleDefaults::records() as $record) {
            Article::query()->updateOrCreate(
                ['slug' => $record['slug']],
                $record,
            );
        }
    }
}
