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
            $cabang[] = array_merge($existing['cabang'][$index] ?? [], [
                'nama' => $item['nama'],
                'alamat' => $item['alamat'],
            ]);
        }

        $payload = LandingContentDefaults::mergeForSlug('kontak', [
            'saluran' => $validated['saluran'],
            'kantor_pusat' => array_merge($existing['kantor_pusat'], $validated['kantor_pusat']),
            'formulir' => $validated['formulir'],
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
