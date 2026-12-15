<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\LandingContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ContactMessageController extends Controller
{
    /**
     * Persist a public contact or complaint submission to the inbox table.
     */
    public function store(StoreContactMessageRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $source = $validated['source'] ?? 'kontak';

        $record = ContactMessage::query()->create([
            'reference_code' => ContactMessage::nextReferenceCode(),
            'source' => $source,
            'sender_name' => $validated['sender_name'],
            'customer_number' => filled($validated['customer_number'] ?? null)
                ? trim((string) $validated['customer_number'])
                : null,
            'phone' => filled($validated['phone'] ?? null)
                ? trim((string) $validated['phone'])
                : '-',
            'category' => $validated['category'],
            'message' => $validated['message'],
            'status' => 'Baru',
            'assigned_unit' => ContactMessage::defaultUnitForCategory($validated['category']),
        ]);

        $kontakDefaults = LandingContent::publishedDataFor('kontak');
        $confirmation = $kontakDefaults['formulir']['pesan_konfirmasi']
            ?? 'Terima kasih, pesan Anda telah diterima oleh tim layanan Tirta Kepri.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$confirmation} (Kode Tiket: {$record->reference_code})",
                'reference_code' => $record->reference_code,
            ], 201);
        }

        return back()->with('contact_status', "{$confirmation} (Kode Tiket: {$record->reference_code})");
    }
}
