<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateHeaderFooterContentRequest;
use App\Models\LandingContent;
use App\Support\CmsImageStorage;
use App\Support\LandingContentDefaults;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class HeaderFooterController extends Controller
{
    /**
     * Display the Control Panel editor for the global Header & Footer.
     */
    public function edit(): View
    {
        $record = LandingContent::findBySlug('header-footer');

        return view('admin.edit-header-footer', [
            'content' => LandingContent::editableDataFor('header-footer'),
            'recordStatus' => $record?->status ?? 'published',
            'publishedAt' => $record?->published_at,
        ]);
    }

    /**
     * Persist draft or published updates for the global Header & Footer.
     */
    public function update(UpdateHeaderFooterContentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $existing = LandingContent::editableDataFor('header-footer');

        $navbar = [];
        foreach (array_values($validated['navbar']) as $index => $item) {
            $navbar[] = array_merge($existing['navbar'][$index] ?? [], [
                'label' => $item['label'],
                'visible' => (bool) ($item['visible'] ?? false),
            ]);
        }

        $payload = LandingContentDefaults::mergeForSlug('header-footer', [
            'header' => array_merge($existing['header'], $validated['header']),
            'navbar' => $navbar,
            'footer' => [
                'deskripsi' => $validated['footer']['deskripsi'],
                'kantor' => $validated['footer']['kantor'],
                'navigasi' => array_values($validated['footer']['navigasi']),
                'layanan' => array_values($validated['footer']['layanan']),
                'hak_cipta' => $validated['footer']['hak_cipta'],
            ],
        ]);

        if ($request->hasFile('logo_image')) {
            $payload['header']['logo'] = CmsImageStorage::storePublic(
                $request->file('logo_image'),
                'header-footer',
            );
        }

        LandingContent::saveContent('header-footer', $validated['action'], $payload, $existing);

        $message = $validated['action'] === 'publish'
            ? 'Pengaturan Header & Footer global berhasil disimpan ke seluruh halaman situs.'
            : 'Draf perubahan Header & Footer tersimpan.';

        return redirect()
            ->route('admin.header-footer.edit')
            ->with('status', $message);
    }
}
