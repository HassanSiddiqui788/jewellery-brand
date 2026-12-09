<?php

declare(strict_types=1);

namespace App\Security;

/**
 * File-backed sliding-window login rate limiter.
 * Persists attempt counters in protected storage/cache/rate_limits so brute-force
 * attempts cannot bypass limits simply by dropping session cookies.
 */
final class LoginRateLimiter
{
    private string $storageDir;

    public function __construct(
        ?string $storageDir = null,
        private readonly int $maxAttempts = 5,
        private readonly int $decaySeconds = 900
    ) {
        $defaultDir = defined('BASE_PATH')
            ? BASE_PATH . '/storage/cache/rate_limits'
            : dirname(__DIR__, 2) . '/storage/cache/rate_limits';

        $this->storageDir = rtrim($storageDir ?? $defaultDir, '/\\');
        if (!is_dir($this->storageDir)) {
            @mkdir($this->storageDir, 0750, true);
        }
    }

    public static function keyFor(string $email, string $ipAddress): string
    {
        return 'admin_login:' . strtolower(trim($email)) . '|' . trim($ipAddress);
    }

    public static function ipKeyFor(string $ipAddress): string
    {
        return 'admin_login_ip:' . trim($ipAddress);
    }

    public function tooManyAttempts(string $key, ?int $maxAttemptsOverride = null): bool
    {
        $limit = $maxAttemptsOverride ?? $this->maxAttempts;
        $record = $this->readValidRecord($key);

        return count($record['attempts']) >= $limit;
    }

    public function availableIn(string $key): int
    {
        $record = $this->readValidRecord($key);
        if (empty($record['attempts'])) {
            return 0;
        }

        $oldest = (int) min($record['attempts']);
        $remaining = ($oldest + $this->decaySeconds) - time();

        return max(0, $remaining);
    }

    public function attempts(string $key): int
    {
        return count($this->readValidRecord($key)['attempts']);
    }

    public function retriesLeft(string $key, ?int $maxAttemptsOverride = null): int
    {
        $limit = $maxAttemptsOverride ?? $this->maxAttempts;
        return max(0, $limit - $this->attempts($key));
    }

    public function hit(string $key): int
    {
        $now = time();
        $path = $this->filePath($key);
        $attempts = [];

        $fp = @fopen($path, 'c+');
        if ($fp !== false) {
            if (@flock($fp, LOCK_EX)) {
                $raw = stream_get_contents($fp);
                $decoded = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
                if (is_array($decoded) && isset($decoded['attempts']) && is_array($decoded['attempts'])) {
                    $cutoff = $now - $this->decaySeconds;
                    foreach ($decoded['attempts'] as $ts) {
                        if (is_int($ts) && $ts > $cutoff) {
                            $attempts[] = $ts;
                        }
                    }
                }
                $attempts[] = $now;

                ftruncate($fp, 0);
                rewind($fp);
                fwrite($fp, (string) json_encode(['attempts' => $attempts]));
                fflush($fp);
                @flock($fp, LOCK_UN);
            }
            fclose($fp);
        }

        return count($attempts);
    }

    public function clear(string $key): void
    {
        $path = $this->filePath($key);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    /**
     * @return array{attempts: list<int>}
     */
    private function readValidRecord(string $key): array
    {
        $path = $this->filePath($key);
        if (!is_file($path)) {
            return ['attempts' => []];
        }

        $raw = @file_get_contents($path);
        if (!is_string($raw) || $raw === '') {
            return ['attempts' => []];
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || !isset($decoded['attempts']) || !is_array($decoded['attempts'])) {
            return ['attempts' => []];
        }

        $cutoff = time() - $this->decaySeconds;
        $valid = [];
        foreach ($decoded['attempts'] as $ts) {
            if (is_int($ts) && $ts > $cutoff) {
                $valid[] = $ts;
            }
        }

        return ['attempts' => $valid];
    }

    private function filePath(string $key): string
    {
        return $this->storageDir . '/' . hash('sha256', $key) . '.json';
    }
}
