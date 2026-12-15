<?php

namespace App\Http\Controllers;

use App\Models\LandingContent;
use Illuminate\Contracts\View\View;

class LandingController extends Controller
{
    /**
     * Render the public Beranda landing page with CMS-managed content.
     */
    public function __invoke(): View
    {
        return view('landing', [
            'content' => LandingContent::publishedBerandaData(),
        ]);
    }
}
