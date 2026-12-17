<?php

namespace Tests\Feature;

use App\Support\CmsImageStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicStorageTest extends TestCase
{
    public function test_serves_uploaded_public_storage_files_via_laravel_fallback_route(): void
    {
        Storage::fake('public');

        $sampleImage = file_get_contents(public_path('images/Kolong Enam.png'));
        $this->assertNotFalse($sampleImage);

        $file = UploadedFile::fake()->createWithContent('foto-berita.png', $sampleImage);
        $relativeUrl = CmsImageStorage::storePublic($file, 'berita');

        $response = $this->get($relativeUrl);

        $response->assertOk();
        $this->assertStringContainsString('max-age=31536000', (string) $response->headers->get('Cache-Control'));
    }

    public function test_rejects_missing_or_traversal_storage_paths(): void
    {
        Storage::fake('public');

        $this->get('/storage/berita/tidak-ada.jpg')->assertNotFound();
        $this->get('/storage/../.env')->assertNotFound();
    }
}
