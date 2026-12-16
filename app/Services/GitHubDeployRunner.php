<?php

namespace App\Services;

use RuntimeException;

class GitHubDeployRunner
{
    /**
     * Dispatch the cPanel auto-pull deploy script asynchronously in the background.
     */
    public function dispatch(string $scriptPath, string $logPath): void
    {
        if (! is_file($scriptPath)) {
            throw new RuntimeException('Deploy script not found.');
        }

        $logDirectory = dirname($logPath);
        if (! is_dir($logDirectory) && ! @mkdir($logDirectory, 0755, true) && ! is_dir($logDirectory)) {
            throw new RuntimeException('Unable to prepare deploy log directory.');
        }

        $command = sprintf(
            'nohup /bin/bash %s >> %s 2>&1 </dev/null &',
            escapeshellarg($scriptPath),
            escapeshellarg($logPath),
        );

        if ($this->isFunctionEnabled('exec')) {
            $output = [];
            $exitCode = 0;
            @exec($command, $output, $exitCode);
            if ($exitCode !== 0) {
                throw new RuntimeException('Failed to dispatch deploy script via exec.');
            }

            return;
        }

        if ($this->isFunctionEnabled('proc_open')) {
            $process = @proc_open($command, [0 => ['file', '/dev/null', 'r'], 1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']], $pipes);
            if (! is_resource($process)) {
                throw new RuntimeException('Failed to dispatch deploy script via proc_open.');
            }
            proc_close($process);

            return;
        }

        if ($this->isFunctionEnabled('popen')) {
            $handle = @popen($command, 'r');
            if (! is_resource($handle)) {
                throw new RuntimeException('Failed to dispatch deploy script via popen.');
            }
            pclose($handle);

            return;
        }

        throw new RuntimeException('PHP shell execution functions (exec, proc_open, popen) are disabled on this server.');
    }

    private function isFunctionEnabled(string $functionName): bool
    {
        if (! function_exists($functionName)) {
            return false;
        }

        $disabled = array_map(
            static fn (string $item): string => strtolower(trim($item)),
            explode(',', (string) ini_get('disable_functions')),
        );

        return ! in_array(strtolower($functionName), $disabled, true);
    }
}
