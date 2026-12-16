<?php

namespace Tests\Feature;

use App\Services\GitHubDeployRunner;
use Illuminate\Testing\TestResponse;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;

class GitHubDeployWebhookTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.deploy.github_secret', 'test-webhook-secret');
        config()->set('services.deploy.branch', 'main');
        config()->set('services.deploy.script', base_path('scripts/cpanel-auto-pull.sh'));
        config()->set('services.deploy.log_file', storage_path('logs/auto-deploy.log'));
    }

    public function test_returns_service_unavailable_when_secret_is_not_configured(): void
    {
        config()->set('services.deploy.github_secret', '');

        $this->postSignedWebhook(['ref' => 'refs/heads/main'], 'push')
            ->assertStatus(503)
            ->assertJson([
                'status' => 'disabled',
            ]);
    }

    public function test_rejects_requests_with_invalid_or_missing_signature(): void
    {
        $this->postJson(route('deploy.github'), ['ref' => 'refs/heads/main'], [
            'X-GitHub-Event' => 'push',
            'X-Hub-Signature-256' => 'sha256=invalid',
        ])->assertForbidden()
            ->assertJson([
                'status' => 'forbidden',
            ]);
    }

    public function test_handles_signed_ping_event_without_running_deploy(): void
    {
        $this->mock(GitHubDeployRunner::class, function (MockInterface $mock): void {
            $mock->shouldNotReceive('dispatch');
        });

        $this->postSignedWebhook(['zen' => 'Design for failure smoothly.'], 'ping')
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'event' => 'ping',
            ]);
    }

    public function test_ignores_push_for_non_target_branch(): void
    {
        $this->mock(GitHubDeployRunner::class, function (MockInterface $mock): void {
            $mock->shouldNotReceive('dispatch');
        });

        $this->postSignedWebhook(['ref' => 'refs/heads/staging'], 'push')
            ->assertStatus(202)
            ->assertJson([
                'status' => 'ignored',
                'reason' => 'branch_mismatch',
                'ref' => 'refs/heads/staging',
            ]);
    }

    public function test_dispatches_background_pull_on_valid_main_push(): void
    {
        $expectedScript = base_path('scripts/cpanel-auto-pull.sh');
        $expectedLog = storage_path('logs/auto-deploy.log');

        $this->mock(GitHubDeployRunner::class, function (MockInterface $mock) use ($expectedScript, $expectedLog): void {
            $mock->shouldReceive('dispatch')
                ->once()
                ->with($expectedScript, $expectedLog);
        });

        $this->postSignedWebhook([
            'ref' => 'refs/heads/main',
            'after' => 'abc123def456',
        ], 'push')
            ->assertStatus(202)
            ->assertJson([
                'status' => 'queued',
                'branch' => 'main',
                'after' => 'abc123def456',
            ]);
    }

    public function test_returns_server_error_when_runner_cannot_execute(): void
    {
        $this->mock(GitHubDeployRunner::class, function (MockInterface $mock): void {
            $mock->shouldReceive('dispatch')
                ->once()
                ->andThrow(new RuntimeException('PHP shell execution functions are disabled.'));
        });

        $this->postSignedWebhook([
            'ref' => 'refs/heads/main',
            'after' => 'abc123def456',
        ], 'push')
            ->assertStatus(500)
            ->assertJson([
                'status' => 'error',
                'message' => 'PHP shell execution functions are disabled.',
            ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function postSignedWebhook(array $payload, string $event): TestResponse
    {
        $body = json_encode($payload, JSON_THROW_ON_ERROR);
        $signature = 'sha256='.hash_hmac('sha256', $body, 'test-webhook-secret');

        return $this->call(
            'POST',
            route('deploy.github'),
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'HTTP_X_GITHUB_EVENT' => $event,
                'HTTP_X_HUB_SIGNATURE_256' => $signature,
            ],
            $body,
        );
    }
}
