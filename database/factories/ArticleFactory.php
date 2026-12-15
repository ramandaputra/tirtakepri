<?php

namespace Database\Factories;

use App\Models\Article;
use App\Support\ArticleDefaults;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(6);
        $media = ArticleDefaults::mediaLibrary()[0]['src'];

        return [
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'title' => $title,
            'excerpt' => fake()->sentence(16),
            'body' => fake()->paragraphs(3, true),
            'primary_category' => 'berita',
            'categories' => ['Berita Perusahaan'],
            'is_featured' => false,
            'status' => 'Terbit',
            'author' => 'Admin Humas',
            'featured_image' => $media,
            'published_label' => '15 Des 2026, 09:00 WIB',
            'published_at' => now(),
        ];
    }
}
