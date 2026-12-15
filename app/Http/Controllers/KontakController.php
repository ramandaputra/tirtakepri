<?php

namespace App\Http\Controllers;

use App\Models\LandingContent;
use Illuminate\Contracts\View\View;

class KontakController extends Controller
{
    /**
     * Render the public Kontak page with CMS-managed content.
     */
    public function __invoke(): View
    {
        return view('kontak', [
            'content' => LandingContent::publishedDataFor('kontak'),
        ]);
    }
}
