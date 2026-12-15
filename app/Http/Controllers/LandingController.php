<?php

namespace App\Http\Controllers;

use App\Models\LandingContent;
use App\Services\PusimpelTmaService;
use Illuminate\Contracts\View\View;

class LandingController extends Controller
{
    /**
     * Render the public Beranda landing page with CMS-managed content and synced TMA readings.
     */
    public function __invoke(PusimpelTmaService $tmaService): View
    {
        $content = LandingContent::publishedBerandaData();
        $content['waduk']['items'] = $tmaService->syncItems($content['waduk']['items'] ?? []);

        return view('landing', [
            'content' => $content,
        ]);
    }
}
