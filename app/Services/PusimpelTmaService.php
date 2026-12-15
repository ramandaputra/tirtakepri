<?php

namespace App\Services;

use App\Support\LandingContentDefaults;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class PusimpelTmaService
{
    public const CACHE_KEY = 'pusimpel_tma_latest_levels';

    /**
     * Fetch latest 4 reservoir water levels from Pusimpel Executive Dashboard, falling back to last cached snapshot.
     *
     * @return array<string, array{tinggi_muka_air: string, status: string}>
     */
    public function fetchLatest(): array
    {
        if (! config('services.pusimpel.tma_sync_enabled', true)) {
            return [];
        }

        $url = (string) config('services.pusimpel.tma_url', 'https://pusimpel.com/dashboard/dashboard-eksekutif');
        $timeout = max(2, (int) config('services.pusimpel.tma_timeout', 5));

        try {
            $response = Http::timeout($timeout)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->get($url);

            if ($response->successful()) {
                $html = $response->body();
                $parsed = $this->parseHtmlItems($html);

                if ($parsed === []) {
                    $parsed = $this->parseChartFallback($html);
                }

                if ($parsed !== []) {
                    Cache::put(self::CACHE_KEY, $parsed, now()->addHours(12));

                    return $parsed;
                }
            }
        } catch (Throwable) {
            // Fall through gracefully to last cached readings or CMS defaults.
        }

        $cached = Cache::get(self::CACHE_KEY, []);

        return is_array($cached) ? $cached : [];
    }

    /**
     * Overlay latest Pusimpel TMA levels and status onto configured reservoir items.
     *
     * @param  list<array<string, mixed>>  $items
     * @return list<array<string, mixed>>
     */
    public function syncItems(array $items): array
    {
        $latest = $this->fetchLatest();

        return array_values(array_map(function (array $item) use ($latest): array {
            $key = $this->resolveReservoirKey((string) ($item['nama'] ?? ''));
            $item['key'] = $key ?? '';

            if ($key !== null && isset($latest[$key])) {
                $item['tinggi_muka_air'] = $latest[$key]['tinggi_muka_air'];
                $item['status'] = $latest[$key]['status'];
            } else {
                $item['tinggi_muka_air'] = LandingContentDefaults::formatTmaDisplay($item['tinggi_muka_air'] ?? '');
            }

            return $item;
        }, $items));
    }

    /**
     * Map reservoir label variations to a canonical key across sources.
     */
    public function resolveReservoirKey(string $name): ?string
    {
        $lower = mb_strtolower($name);

        if (str_contains($lower, 'pulai')) {
            return 'sei-pulai';
        }
        if (str_contains($lower, 'gesek')) {
            return 'sei-gesek';
        }
        if (str_contains($lower, 'jago')) {
            return 'sei-jago';
        }
        if (str_contains($lower, 'kolong') || str_contains($lower, 'enam')) {
            return 'kolong-enam';
        }

        return null;
    }

    /**
     * Parse the executive dashboard `.tma-item` cards via DOMXPath.
     *
     * @return array<string, array{tinggi_muka_air: string, status: string}>
     */
    private function parseHtmlItems(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }

        libxml_use_internal_errors(true);
        $dom = new DOMDocument;
        $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);
        $nodes = $xpath->query("//div[contains(concat(' ', normalize-space(@class), ' '), ' tma-item ')]");
        if ($nodes === false || $nodes->length === 0) {
            return [];
        }

        $results = [];

        foreach ($nodes as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }

            $nameText = trim((string) $xpath->query('.//h6', $node)?->item(0)?->textContent);
            $valText = trim((string) $xpath->query(".//span[contains(@class, 'font-weight-bold')]", $node)?->item(0)?->textContent);
            $badgeText = trim((string) $xpath->query(".//span[contains(@class, 'badge')]", $node)?->item(0)?->textContent);

            $key = $this->resolveReservoirKey($nameText);
            if ($key === null || $valText === '') {
                continue;
            }

            $results[$key] = [
                'tinggi_muka_air' => LandingContentDefaults::formatTmaDisplay($valText),
                'status' => $this->mapStatus($badgeText),
            ];
        }

        return $results;
    }

    /**
     * Fallback parser extracting the latest measurement from the embedded `rawTmaChart` JS payload.
     *
     * @return array<string, array{tinggi_muka_air: string, status: string}>
     */
    private function parseChartFallback(string $html): array
    {
        if (preg_match('/var\s+rawTmaChart\s*=\s*(\{.*?\});/s', $html, $matches) !== 1) {
            return [];
        }

        $decoded = json_decode($matches[1], true);
        if (! is_array($decoded) || ! isset($decoded['series']) || ! is_array($decoded['series'])) {
            return [];
        }

        $results = [];

        foreach ($decoded['series'] as $seriesKey => $series) {
            if (! is_array($series) || ! isset($series['data']) || ! is_array($series['data']) || $series['data'] === []) {
                continue;
            }

            $canonicalKey = $this->resolveReservoirKey((string) $seriesKey.' '.($series['nama'] ?? ''));
            if ($canonicalKey === null) {
                continue;
            }

            $latestValue = end($series['data']);
            if (! is_numeric($latestValue)) {
                continue;
            }

            $valFloat = (float) $latestValue;
            $normal = is_numeric($series['normal'] ?? null) ? (float) $series['normal'] : 0.0;
            $ratio = $normal > 0 ? ($valFloat / $normal) : 1.0;

            $status = match (true) {
                $ratio < 0.5 => 'Kritis',
                $ratio < 0.7 => 'Siaga',
                default => 'Normal',
            };

            $results[$canonicalKey] = [
                'tinggi_muka_air' => LandingContentDefaults::formatTmaDisplay($valFloat),
                'status' => $status,
            ];
        }

        return $results;
    }

    /**
     * Normalize Pusimpel alert badges into canonical Tirta Kepri status values.
     */
    private function mapStatus(string $badgeText): string
    {
        $lower = mb_strtolower($badgeText);

        if (str_contains($lower, 'kritis')) {
            return 'Kritis';
        }
        if (str_contains($lower, 'waspada') || str_contains($lower, 'siaga')) {
            return 'Siaga';
        }

        return 'Normal';
    }
}
