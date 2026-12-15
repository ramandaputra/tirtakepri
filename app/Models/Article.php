<?php

namespace App\Models;

use App\Support\ArticleDefaults;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    public const STATUSES = ['Terbit', 'Draft', 'Menunggu'];

    /**
     * @var list<string>
     */
    public const CATEGORY_OPTIONS = [
        'Berita Utama (Featured)',
        'Berita Perusahaan',
        'Pengumuman Gangguan',
        'Layanan Pelanggan',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'title',
        'excerpt',
        'body',
        'primary_category',
        'categories',
        'is_featured',
        'status',
        'author',
        'featured_image',
        'published_label',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'categories' => 'array',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Retrieve published articles ordered with featured spotlight first, falling back when unmigrated.
     *
     * @return Collection<int, self>
     */
    public static function publishedList(): Collection
    {
        if (! Schema::hasTable((new self)->getTable())) {
            return new Collection(array_map(
                fn (array $row): self => (new self)->forceFill($row),
                ArticleDefaults::records(),
            ));
        }

        return self::query()
            ->where('status', 'Terbit')
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Resolve a single published article by slug, or hydrated default if unmigrated.
     */
    public static function findPublishedBySlug(string $slug): ?self
    {
        if (! Schema::hasTable((new self)->getTable())) {
            foreach (ArticleDefaults::records() as $row) {
                if ($row['slug'] === $slug) {
                    return (new self)->forceFill($row);
                }
            }

            return null;
        }

        return self::query()
            ->where('status', 'Terbit')
            ->where('slug', $slug)
            ->first();
    }

    /**
     * Generate a unique slug derived from title or custom slug string.
     */
    public static function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'berita-tirta-kepri';
        $candidate = $base;
        $counter = 2;

        while (
            self::query()
                ->where('slug', $candidate)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = "{$base}-{$counter}";
            $counter++;
        }

        return $candidate;
    }

    /**
     * Infer the public filter key ('berita', 'pengumuman', 'layanan') from selected categories.
     *
     * @param  list<string>  $categories
     */
    public static function inferPrimaryCategory(array $categories): string
    {
        if (in_array('Pengumuman Gangguan', $categories, true)) {
            return 'pengumuman';
        }

        if (in_array('Layanan Pelanggan', $categories, true)) {
            return 'layanan';
        }

        return 'berita';
    }

    /**
     * Display label for the card category pill.
     */
    public function categoryPillLabel(): string
    {
        return match ($this->primary_category) {
            'pengumuman' => 'Pengumuman',
            'layanan' => 'Layanan',
            default => 'Berita',
        };
    }

    /**
     * Badge styling classes for the public grid card category pill.
     */
    public function categoryPillClasses(): string
    {
        if ($this->primary_category === 'layanan') {
            return 'bg-light-secondary-container text-light-on-secondary-container';
        }

        return 'bg-light-surface-variant text-light-primary';
    }

    /**
     * Primary spotlight badge label.
     */
    public function spotlightBadgeLabel(): string
    {
        $categories = (array) ($this->categories ?? []);

        if ($this->is_featured || in_array('Berita Utama (Featured)', $categories, true)) {
            return 'Berita Utama';
        }

        return $categories[0] ?? 'Berita Perusahaan';
    }

    /**
     * Short display date derived from published_label.
     */
    public function displayDate(): string
    {
        return Str::before((string) $this->published_label, ',');
    }
}
