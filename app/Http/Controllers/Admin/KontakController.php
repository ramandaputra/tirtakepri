<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateKontakContentRequest;
use App\Models\LandingContent;
use App\Support\CmsImageStorage;
use App\Support\LandingContentDefaults;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class KontakController extends Controller
{
    /**
     * Display the Control Panel editor for the Kontak page.
     */
    public function edit(): View
    {
        $record = LandingContent::findBySlug('kontak');

        return view('admin.edit-kontak', [
            'content' => LandingContent::editableDataFor('kontak'),
            'recordStatus' => $record?->status ?? 'published',
            'publishedAt' => $record?->published_at,
        ]);
    }

    /**
     * Persist draft or published updates for the Kontak page.
     */
    public function update(UpdateKontakContentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $existing = LandingContent::editableDataFor('kontak');

        $cabang = [];
        foreach (array_values($validated['cabang']) as $index => $item) {
            $cabang[] = array_merge($existing['cabang'][$index] ?? [], array_filter([
                'wilayah' => $item['wilayah'] ?? null,
                'label' => $item['label'] ?? null,
                'nama' => $item['nama'],
                'alamat' => $item['alamat'],
                'maps_url' => $item['maps_url'] ?? null,
            ], static fn (mixed $value): bool => $value !== null));
        }

        $bannerIncoming = isset($validated['banner'])
            ? array_filter($validated['banner'], static fn (mixed $value): bool => $value !== null)
            : [];
        $formulirIncoming = isset($validated['formulir']) && is_array($validated['formulir'])
            ? array_filter(
                $validated['formulir'],
                static fn (mixed $value): bool => $value !== null,
            )
            : [];
        $cabangSectionIncoming = isset($validated['cabang_section'])
            ? array_filter($validated['cabang_section'], static fn (mixed $value): bool => $value !== null)
            : [];

        $payload = LandingContentDefaults::mergeForSlug('kontak', [
            'banner' => array_merge($existing['banner'], $bannerIncoming),
            'saluran' => $validated['saluran'],
            'kantor_pusat' => array_merge($existing['kantor_pusat'], $validated['kantor_pusat']),
            'formulir' => array_merge($existing['formulir'], $formulirIncoming),
            'cabang_section' => array_merge($existing['cabang_section'], $cabangSectionIncoming),
            'cabang' => $cabang,
        ]);

        if ($request->hasFile('kantor_image')) {
            $payload['kantor_pusat']['image'] = CmsImageStorage::storePublic(
                $request->file('kantor_image'),
                'kontak',
            );
        }

        LandingContent::saveContent('kontak', $validated['action'], $payload, $existing);

        $message = $validated['action'] === 'publish'
            ? 'Konten halaman Kontak berhasil diterbitkan ke situs publik.'
            : 'Draf perubahan Kontak tersimpan.';

        return redirect()
            ->route('admin.kontak.edit')
            ->with('status', $message);
    }
}
