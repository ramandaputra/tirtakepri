<?php

namespace App\Http\Controllers;

use App\Models\LandingContent;
use Illuminate\Contracts\View\View;

class ProfilController extends Controller
{
    /**
     * Render the public Profil page with CMS-managed content.
     */
    public function __invoke(): View
    {
        return view('profil', [
            'content' => LandingContent::publishedDataFor('profil'),
        ]);
    }
}
