<?php

namespace App\Http\Controllers;

use App\Services\PusimpelTagihanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CekTagihanController extends Controller
{
    /**
     * Look up live customer billing information from Pusimpel.
     */
    public function __invoke(Request $request, PusimpelTagihanService $service): JsonResponse
    {
        $validated = $request->validate([
            'nosamb' => ['required_without:token', 'nullable', 'string', 'max:20'],
            'token' => ['required_without:nosamb', 'nullable', 'string', 'max:512'],
        ]);

        $result = isset($validated['token']) && $validated['token'] !== ''
            ? $service->lookupByToken($validated['token'])
            : $service->lookup((string) ($validated['nosamb'] ?? ''));

        $statusCode = match ($result['status']) {
            'invalid' => 422,
            'not_found' => 404,
            'error' => 502,
            default => 200,
        };

        return response()->json($result, $statusCode);
    }
}
