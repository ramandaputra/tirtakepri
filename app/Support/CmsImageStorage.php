<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CmsImageStorage
{
    /**
     * Store an uploaded CMS image on the public disk and return its relative URL.
     */
    public static function storePublic(UploadedFile $file, string $directory): string
    {
        $path = Storage::disk('public')->putFile($directory, $file);
        $fullPath = Storage::disk('public')->path($path);

        if (is_file($fullPath)) {
            @chmod(dirname($fullPath), 0755);
            @chmod($fullPath, 0644);
        }

        return '/storage/'.$path;
    }
}
