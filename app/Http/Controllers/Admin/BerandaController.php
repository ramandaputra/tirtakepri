<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBerandaContentRequest;
use App\Models\LandingContent;
use App\Support\CmsImageStorage;
use App\Support\LandingContentDefaults;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class BerandaController extends Controller
{
    /**
     * Display the Control Panel editor for the Beranda landing page.
     */
    public function edit(): View
    {
        $record = LandingContent::findBeranda();

        return view('admin.edit-beranda', [
            'content' => LandingContent::editableBerandaData(),
            'recordStatus' => $record?->status ?? 'published',
            'publishedAt' => $record?->published_at,
        ]);
    }

    /**
     * Persist draft or published updates for the Beranda landing page.
     */
    public function update(UpdateBerandaContentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $existing = LandingContent::editableBerandaData();

        $infoPelangganIncoming = array_filter(
            $validated['info_pelanggan'],
            static fn (mixed $value): bool => $value !== null,
        );
        $infoPelangganIncoming['advisories'] = array_values($validated['info_pelanggan']['advisories']);

        $profilIncoming = array_filter(
            $validated['profil'],
            static fn (mixed $value): bool => $value !== null,
        );
        $profilIncoming['metrics'] = array_values($validated['profil']['metrics']);

        $wadukIncoming = array_filter(
            $validated['waduk'],
            static fn (mixed $value): bool => $value !== null,
        );
        $wadukIncoming['items'] = $this->mergeIndexedItems(
            $existing['waduk']['items'],
            $validated['waduk']['items'],
        );

        $mitraPayload = $existing['mitra'];
        if (isset($validated['mitra']) && is_array($validated['mitra'])) {
            $hasMitraItemsField = ! empty($validated['mitra']['has_items']) || array_key_exists('items', $validated['mitra']);
            $mitraIncoming = array_filter(
                $validated['mitra'],
                static fn (mixed $value): bool => $value !== null,
            );
            unset($mitraIncoming['has_items']);
            $mitraPayload = array_merge($mitraPayload, $mitraIncoming);

            if ($hasMitraItemsField) {
                $mitraItems = [];
                foreach ($validated['mitra']['items'] ?? [] as $index => $partner) {
                    $image = trim((string) ($partner['existing_image'] ?? ''));

                    if ($request->hasFile("mitra_images.{$index}")) {
                        $image = CmsImageStorage::storePublic($request->file("mitra_images.{$index}"), 'beranda/mitra');
                    }

                    $mitraItems[] = [
                        'nama' => $partner['nama'],
                        'image' => $image !== '' ? $image : '/images/logo.png',
                    ];
                }

                $mitraPayload['items'] = $mitraItems;
            }
        }

        $beritaSectionIncoming = isset($validated['berita_section'])
            ? array_filter($validated['berita_section'], static fn (mixed $value): bool => $value !== null)
            : [];

        $kontakSectionIncoming = isset($validated['kontak_section'])
            ? array_filter($validated['kontak_section'], static fn (mixed $value): bool => $value !== null)
            : [];

        $payload = LandingContentDefaults::mergeWithDefaults([
            'hero' => array_merge($existing['hero'], $validated['hero']),
            'quick_services' => $this->mergeIndexedItems(
                $existing['quick_services'],
                $validated['quick_services'],
            ),
            'info_pelanggan' => array_merge($existing['info_pelanggan'], $infoPelangganIncoming),
            'profil' => array_merge($existing['profil'], $profilIncoming),
            'waduk' => array_merge($existing['waduk'], $wadukIncoming),
            'mitra' => $mitraPayload,
            'berita_section' => array_merge($existing['berita_section'], $beritaSectionIncoming),
            'kontak_section' => array_merge($existing['kontak_section'], $kontakSectionIncoming),
        ]);

        if ($request->hasFile('hero_image')) {
            $payload['hero']['image'] = CmsImageStorage::storePublic($request->file('hero_image'), 'beranda');
        }

        if ($request->hasFile('profil_image')) {
            $payload['profil']['image'] = CmsImageStorage::storePublic($request->file('profil_image'), 'beranda');
        }

        foreach (range(0, 3) as $index) {
            if ($request->hasFile("waduk_images.{$index}")) {
                $payload['waduk']['items'][$index]['image'] = CmsImageStorage::storePublic(
                    $request->file("waduk_images.{$index}"),
                    'beranda',
                );
            }
        }

        LandingContent::saveContent('beranda', $validated['action'], $payload, $existing);

        $message = $validated['action'] === 'publish'
            ? 'Konten halaman Beranda berhasil diterbitkan ke situs publik.'
            : 'Draf perubahan Beranda tersimpan.';

        return redirect()
            ->route('admin.beranda.edit')
            ->with('status', $message);
    }

    /**
     * Merge validated form fields over existing indexed array items while preserving metadata.
     *
     * @param  array<int, array<string, mixed>>  $existing
     * @param  array<int, array<string, mixed>>  $incoming
     * @return array<int, array<string, mixed>>
     */
    private function mergeIndexedItems(array $existing, array $incoming): array
    {
        $merged = [];

        foreach (array_values($incoming) as $index => $item) {
            $merged[] = array_merge($existing[$index] ?? [], $item);
        }

        return $merged;
    }
}
