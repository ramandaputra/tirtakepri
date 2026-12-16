<?php

namespace App\Http\Controllers;

use App\Services\GitHubDeployRunner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GitHubDeployWebhookController extends Controller
{
    /**
     * Verify GitHub webhook signature and trigger background deployment on main pushes.
     */
    public function __invoke(Request $request, GitHubDeployRunner $runner): JsonResponse
    {
        $secret = (string) config('services.deploy.github_secret', '');
        if ($secret === '') {
            return response()->json([
                'status' => 'disabled',
                'message' => 'Deploy webhook secret is not configured.',
            ], 503);
        }

        $signature = (string) $request->header('X-Hub-Signature-256', '');
        $expectedSignature = 'sha256='.hash_hmac('sha256', $request->getContent(), $secret);

        if ($signature === '' || ! hash_equals($expectedSignature, $signature)) {
            return response()->json([
                'status' => 'forbidden',
                'message' => 'Invalid signature.',
            ], 403);
        }

        $event = strtolower((string) $request->header('X-GitHub-Event', 'push'));

        if ($event === 'ping') {
            return response()->json([
                'status' => 'ok',
                'event' => 'ping',
                'message' => 'GitHub deploy webhook ready.',
            ]);
        }

        if ($event !== 'push') {
            return response()->json([
                'status' => 'ignored',
                'event' => $event,
            ], 202);
        }

        $payload = $this->extractPayload($request);
        $branch = (string) config('services.deploy.branch', 'main');
        $expectedRef = 'refs/heads/'.$branch;
        $ref = (string) ($payload['ref'] ?? '');

        if ($ref !== $expectedRef) {
            return response()->json([
                'status' => 'ignored',
                'reason' => 'branch_mismatch',
                'ref' => $ref,
            ], 202);
        }

        try {
            $runner->dispatch(
                (string) config('services.deploy.script'),
                (string) config('services.deploy.log_file'),
            );
        } catch (RuntimeException $exception) {
            Log::error('GitHub deploy webhook failed to dispatch script.', [
                'error' => $exception->getMessage(),
                'after' => $payload['after'] ?? null,
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 500);
        }

        Log::info('GitHub deploy webhook dispatched.', [
            'branch' => $branch,
            'after' => $payload['after'] ?? null,
        ]);

        return response()->json([
            'status' => 'queued',
            'branch' => $branch,
            'after' => $payload['after'] ?? null,
        ], 202);
    }

    /**
     * @return array<string, mixed>
     */
    private function extractPayload(Request $request): array
    {
        if ($request->has('payload')) {
            $decoded = json_decode((string) $request->input('payload'), true);

            return is_array($decoded) ? $decoded : [];
        }

        $decoded = json_decode($request->getContent(), true);

        return is_array($decoded) ? $decoded : $request->all();
    }
}
