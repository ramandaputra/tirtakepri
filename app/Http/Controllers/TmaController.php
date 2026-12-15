<?php

namespace App\Http\Controllers;

use App\Models\LandingContent;
use App\Services\PusimpelTmaService;
use Illuminate\Http\JsonResponse;

class TmaController extends Controller
{
    /**
     * Return live synchronized water level readings for the 4 main reservoirs.
     */
    public function __invoke(PusimpelTmaService $tmaService): JsonResponse
    {
        $content = LandingContent::publishedBerandaData();
        $items = $tmaService->syncItems($content['waduk']['items'] ?? []);

        return response()
            ->json([
                'items' => array_map(fn (array $item): array => [
                    'key' => $item['key'] ?? '',
                    'nama' => $item['nama'] ?? '',
                    'tinggi_muka_air' => $item['tinggi_muka_air'] ?? '',
                    'status' => $item['status'] ?? 'Normal',
                ], $items),
            ])
            ->header('Cache-Control', 'no-store, max-age=0');
    }
}
