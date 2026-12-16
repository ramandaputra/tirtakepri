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
        foreach (array_values($validated['infrastruktur']['units']) as $index => $unit) {
            $unitData = is_array($unit) ? $unit : ['nama' => $unit];
            $units[] = array_merge($existing['infrastruktur']['units'][$index] ?? [], $unitData);
        }

        $bidangItems = [];
        foreach (array_values($validated['direksi']['bidang']) as $index => $bidang) {
            $bidangData = is_array($bidang) ? $bidang : ['nama' => $bidang];
            $bidangItems[] = array_merge($existing['direksi']['bidang'][$index] ?? [], $bidangData);
        }

        $bannerIncoming = isset($validated['banner'])
            ? array_filter($validated['banner'], static fn (mixed $value): bool => $value !== null)
            : [];

        $identitasIncoming = array_filter(
            $validated['identitas'],
            static fn (mixed $value): bool => $value !== null,
        );

        $visiMisiIncoming = array_filter(
            $validated['visi_misi'],
            static fn (mixed $value): bool => $value !== null,
        );
        $visiMisiIncoming['misi'] = array_values($validated['visi_misi']['misi']);

        $direksiIncoming = array_filter(
            $validated['direksi'],
            static fn (mixed $value): bool => $value !== null,
        );
        $direksiIncoming['bidang'] = $bidangItems;

        $infrastrukturIncoming = array_filter(
            $validated['infrastruktur'],
            static fn (mixed $value): bool => $value !== null,
        );
        $infrastrukturIncoming['units'] = $units;

        $payload = LandingContentDefaults::mergeForSlug('profil', [
            'banner' => array_merge($existing['banner'], $bannerIncoming),
            'identitas' => array_merge($existing['identitas'], $identitasIncoming),
            'visi_misi' => array_merge($existing['visi_misi'], $visiMisiIncoming),
            'direksi' => array_merge($existing['direksi'], $direksiIncoming),
            'infrastruktur' => array_merge($existing['infrastruktur'], $infrastrukturIncoming),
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
