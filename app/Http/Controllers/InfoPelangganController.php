<?php

namespace App\Http\Controllers;

use App\Models\LandingContent;
use Illuminate\Contracts\View\View;

class InfoPelangganController extends Controller
{
    /**
     * Render the public Info Pelanggan page with CMS-managed content.
     */
    public function __invoke(): View
    {
        return view('info-pelanggan', [
            'content' => LandingContent::publishedDataFor('info-pelanggan'),
        ]);
    }
}
