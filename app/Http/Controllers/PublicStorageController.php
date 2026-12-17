<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicStorageController extends Controller
{
    /**
     * Serve uploaded public-disk files through Laravel when web-server symlinks are unavailable.
     */
    public function __invoke(string $path): BinaryFileResponse
    {
        $normalized = str_replace('\\', '/', ltrim($path, '/'));

        if (
            $normalized === ''
            || str_starts_with($normalized, '..')
            || str_contains($normalized, '../')
            || str_contains($normalized, '/..')
            || str_contains($normalized, "\0")
        ) {
            abort(404);
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($normalized)) {
            abort(404);
        }

        $fullPath = $disk->path($normalized);

        if (! is_file($fullPath)) {
            abort(404);
        }

        return response()->file($fullPath, [
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
}
