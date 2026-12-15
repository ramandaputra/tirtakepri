<?php

namespace App\Models;

use App\Support\LandingContentDefaults;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class LandingContent extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'status',
        'draft_data',
        'published_data',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'draft_data' => 'array',
            'published_data' => 'array',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Retrieve a CMS page record by slug when the table is migrated.
     */
    public static function findBySlug(string $slug): ?self
    {
        if (! Schema::hasTable((new self)->getTable())) {
            return null;
        }

        return self::query()->where('slug', $slug)->first();
    }

    /**
     * Retrieve the stored Beranda record when the table is migrated.
     */
    public static function findBeranda(): ?self
    {
        return self::findBySlug('beranda');
    }

    /**
     * Resolve published content for a given CMS page slug.
     *
     * @return array<string, mixed>
     */
    public static function publishedDataFor(string $slug): array
    {
        $record = self::findBySlug($slug);

        return LandingContentDefaults::mergeForSlug($slug, $record?->published_data);
    }

    /**
     * Resolve editable content (draft preferred, then published, then defaults) for a CMS page slug.
     *
     * @return array<string, mixed>
     */
    public static function editableDataFor(string $slug): array
    {
        $record = self::findBySlug($slug);
        $source = $record?->draft_data ?? $record?->published_data;

        return LandingContentDefaults::mergeForSlug($slug, $source);
    }

    /**
     * Resolve published content for the public Beranda page.
     *
     * @return array<string, mixed>
     */
    public static function publishedBerandaData(): array
    {
        return self::publishedDataFor('beranda');
    }

    /**
     * Resolve editable content for the Beranda CMS editor.
     *
     * @return array<string, mixed>
     */
    public static function editableBerandaData(): array
    {
        return self::editableDataFor('beranda');
    }

    /**
     * Persist draft or published CMS content for a page slug and return the status message.
     *
     * @param  array<string, mixed>  $payload
     * @param  array<string, mixed>  $fallbackPublished
     */
    public static function saveContent(string $slug, string $action, array $payload, array $fallbackPublished): self
    {
        $record = self::query()->firstOrNew(['slug' => $slug]);
        $record->draft_data = $payload;

        if ($action === 'publish') {
            $record->published_data = $payload;
            $record->status = 'published';
            $record->published_at = now();
        } else {
            if ($record->published_data === null) {
                $record->published_data = $fallbackPublished;
            }
            $record->status = 'draft';
        }

        $record->save();

        return $record;
    }
}
