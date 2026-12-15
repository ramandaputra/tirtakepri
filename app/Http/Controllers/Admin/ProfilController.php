<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfilContentRequest;
use App\Models\LandingContent;
use App\Support\CmsImageStorage;
use App\Support\LandingContentDefaults;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProfilController extends Controller
{
    /**
     * Display the Control Panel editor for the Profil page.
     */
    public function edit(): View
    {
        $record = LandingContent::findBySlug('profil');

        return view('admin.edit-profil', [
            'content' => LandingContent::editableDataFor('profil'),
            'recordStatus' => $record?->status ?? 'published',
            'publishedAt' => $record?->published_at,
        ]);
    }

    /**
     * Persist draft or published updates for the Profil page.
     */
    public function update(UpdateProfilContentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $existing = LandingContent::editableDataFor('profil');

        $units = [];
        foreach (array_values($validated['infrastruktur']['units']) as $index => $name) {
            $units[] = array_merge($existing['infrastruktur']['units'][$index] ?? [], [
                'nama' => $name,
            ]);
        }

        $bidangItems = [];
        foreach (array_values($validated['direksi']['bidang']) as $index => $name) {
            $bidangItems[] = array_merge($existing['direksi']['bidang'][$index] ?? [], [
                'nama' => $name,
            ]);
        }

        $payload = LandingContentDefaults::mergeForSlug('profil', [
            'identitas' => array_merge($existing['identitas'], $validated['identitas']),
            'visi_misi' => [
                'visi' => $validated['visi_misi']['visi'],
                'misi' => array_values($validated['visi_misi']['misi']),
            ],
            'direksi' => array_merge($existing['direksi'], [
                'nama' => $validated['direksi']['nama'],
                'kutipan' => $validated['direksi']['kutipan'],
                'bidang' => $bidangItems,
            ]),
            'infrastruktur' => [
                'units' => $units,
                'wilayah_layanan' => $validated['infrastruktur']['wilayah_layanan'],
            ],
        ]);

        if ($request->hasFile('identitas_image')) {
            $payload['identitas']['image'] = CmsImageStorage::storePublic(
                $request->file('identitas_image'),
                'profil',
            );
        }

        if ($request->hasFile('direksi_image')) {
            $payload['direksi']['image'] = CmsImageStorage::storePublic(
                $request->file('direksi_image'),
                'profil',
            );
        }

        LandingContent::saveContent('profil', $validated['action'], $payload, $existing);

        $message = $validated['action'] === 'publish'
            ? 'Konten halaman Profil berhasil diterbitkan ke situs publik.'
            : 'Draf perubahan Profil tersimpan.';

        return redirect()
            ->route('admin.profil.edit')
            ->with('status', $message);
    }
}
