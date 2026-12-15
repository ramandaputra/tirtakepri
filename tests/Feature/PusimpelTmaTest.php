<?php

namespace Tests\Feature;

use App\Services\PusimpelTmaService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PusimpelTmaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::forget(PusimpelTmaService::CACHE_KEY);
        config()->set('services.pusimpel.tma_sync_enabled', true);
        config()->set('services.pusimpel.tma_url', 'https://pusimpel.com/dashboard/dashboard-eksekutif');
    }

    public function test_landing_page_syncs_latest_tma_from_pusimpel_executive_dashboard(): void
    {
        $html = <<<'HTML'
        <html>
        <body>
            <div class="tma-item">
                <h6>Waduk Sei Pulai</h6>
                <span class="font-weight-bold text-warning">1.35 m</span>
                <span class="badge badge-warning">Waspada (28%)</span>
            </div>
            <div class="tma-item">
                <h6>Waduk Sei Gesek</h6>
                <span class="font-weight-bold text-success">2.65 m</span>
                <span class="badge badge-success">Aman (76%)</span>
            </div>
            <div class="tma-item">
                <h6>Waduk Sei Jago</h6>
                <span class="font-weight-bold text-danger">0.85 m</span>
                <span class="badge badge-danger">Kritis (16%)</span>
            </div>
            <div class="tma-item">
                <h6>Kolong Enam (Kijang)</h6>
                <span class="font-weight-bold text-danger">-0.15 m</span>
                <span class="badge badge-danger">Kritis (0%)</span>
            </div>
        </body>
        </html>
        HTML;

        Http::fake([
            'https://pusimpel.com/dashboard/dashboard-eksekutif' => Http::response($html, 200),
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('1.35 m')
            ->assertSee('2.65 m')
            ->assertSee('0.85 m')
            ->assertSee('-0.15 m')
            ->assertSee('Siaga')
            ->assertSee('Normal')
            ->assertSee('Kritis');

        $apiResponse = $this->getJson(route('tma.latest'));

        $apiResponse->assertOk()
            ->assertJsonFragment([
                'key' => 'sei-pulai',
                'tinggi_muka_air' => '1.35 m',
                'status' => 'Siaga',
            ])
            ->assertJsonFragment([
                'key' => 'kolong-enam',
                'tinggi_muka_air' => '-0.15 m',
                'status' => 'Kritis',
            ]);
    }

    public function test_landing_page_falls_back_to_cached_or_default_tma_when_pusimpel_is_unavailable(): void
    {
        Cache::put(PusimpelTmaService::CACHE_KEY, [
            'sei-pulai' => ['tinggi_muka_air' => '1.42 m', 'status' => 'Kritis'],
        ], now()->addHours(1));

        Http::fake([
            'https://pusimpel.com/dashboard/dashboard-eksekutif' => Http::response('Server Error', 500),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('1.42 m');
    }
}
