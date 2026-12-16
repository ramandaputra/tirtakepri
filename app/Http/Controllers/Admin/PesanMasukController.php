<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class PesanMasukController extends Controller
{
    /**
     * Display the Control Panel inbox of public contact submissions.
     */
    public function index(): View
    {
        $messages = ContactMessage::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $counts = [
            'all' => $messages->count(),
            'Baru' => $messages->where('status', 'Baru')->count(),
            'Diproses' => $messages->where('status', 'Diproses')->count(),
            'Selesai' => $messages->where('status', 'Selesai')->count(),
        ];

        $selectedId = request()->integer('pesan');
        $selectedMessage = $selectedId > 0
            ? $messages->firstWhere('id', $selectedId)
            : null;
        $selectedMessage = $selectedMessage ?? $messages->first();

        return view('admin.pesan-masuk', [
            'messages' => $messages,
            'counts' => $counts,
            'selectedMessage' => $selectedMessage,
        ]);
    }

    /**
     * Update status, assigned unit, and admin follow-up notes for an inbox message.
     */
    public function update(UpdateContactMessageRequest $request, ContactMessage $contactMessage): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $contactMessage->update([
            'status' => $validated['status'],
            'assigned_unit' => $validated['assigned_unit'],
            'admin_notes' => $validated['admin_notes'] ?? null,
            'handled_at' => $validated['status'] === 'Baru' ? null : ($contactMessage->handled_at ?? now()),
        ]);

        $feedback = "Status pesan {$contactMessage->reference_code} diperbarui menjadi {$contactMessage->status}.";

        if ($request->expectsJson()) {
            $counts = [
                'all' => ContactMessage::query()->count(),
                'Baru' => ContactMessage::query()->where('status', 'Baru')->count(),
                'Diproses' => ContactMessage::query()->where('status', 'Diproses')->count(),
                'Selesai' => ContactMessage::query()->where('status', 'Selesai')->count(),
            ];

            return response()->json([
                'message' => $feedback,
                'counts' => $counts,
                'item' => [
                    'id' => $contactMessage->id,
                    'reference_code' => $contactMessage->reference_code,
                    'status' => $contactMessage->status,
                    'assigned_unit' => $contactMessage->assigned_unit,
                    'admin_notes' => $contactMessage->admin_notes ?? '',
                ],
            ]);
        }

        return redirect()
            ->route('admin.pesan-masuk.index', ['pesan' => $contactMessage->id])
            ->with('status', $feedback);
    }

    /**
     * Delete a single inbox message.
     */
    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $code = $contactMessage->reference_code;
        $contactMessage->delete();

        return redirect()
            ->route('admin.pesan-masuk.index')
            ->with('status', "Pesan {$code} berhasil dihapus.");
    }

    /**
     * Delete all inbox messages.
     */
    public function clear(): RedirectResponse
    {
        ContactMessage::query()->delete();

        return redirect()
            ->route('admin.pesan-masuk.index')
            ->with('status', 'Seluruh pesan masuk berhasil dikosongkan.');
    }
}
