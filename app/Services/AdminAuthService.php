<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Admin;
use App\Policies\AdminPolicy;
use App\Repositories\AdminRepository;
use App\Security\LoginRateLimiter;
use Core\Application;
use Core\Database\Connection;
use Core\Session\SessionManager;

/**
 * Isolated Admin Authentication & Session Service.
 *
 * Strictly separated from storefront customer authentication (`AuthService`):
 * - Uses dedicated cookie/session name `jarwaya_admin_session`.
 * - Stores state strictly under `_admin_auth` namespace.
 * - Verifies credentials against `admins` table (never `users` table).
 * - Enforces active status, RBAC role check, CSRF protection, rate limiting, and session regeneration.
 */
final class AdminAuthService
{
    public const ADMIN_SESSION_NAME = 'jarwaya_admin_session';
    public const SESSION_KEY = '_admin_auth';
    private const SESSION_CSRF_KEY = '_admin_csrf_token';

    /**
     * Dummy bcrypt hash used to equalize password_verify timing when an email is not found.
     */
    private const DUMMY_HASH = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';

    private static ?SessionManager $adminSession = null;

    /**
     * Returns the isolated Admin SessionManager instance.
     */
    public static function session(): SessionManager
    {
        if (self::$adminSession instanceof SessionManager) {
            return self::$adminSession;
        }

        $secureConfig = function_exists('env') ? env('SESSION_COOKIE_SECURE', 'auto') : 'auto';
        $lifetime = function_exists('env') ? max(5, (int) env('ADMIN_SESSION_LIFETIME', 60)) : 60;
        $sessionName = function_exists('env')
            ? (string) env('ADMIN_SESSION_NAME', self::ADMIN_SESSION_NAME)
            : self::ADMIN_SESSION_NAME;

        self::$adminSession = new SessionManager([
            'driver' => 'file',
            'name' => $sessionName !== '' ? $sessionName : self::ADMIN_SESSION_NAME,
            'lifetime' => $lifetime,
            'path' => '/',
            'domain' => '',
            'secure' => $secureConfig,
            'http_only' => true,
            'same_site' => 'Lax',
            'use_strict_mode' => true,
            'use_only_cookies' => true,
        ]);

        return self::$adminSession;
    }

    /**
     * Resets cached SessionManager (useful in automated tests).
     */
    public static function resetSessionInstance(): void
    {
        self::$adminSession = null;
    }

    public static function startSession(): bool
    {
        return self::session()->start();
    }

    /**
     * Generates or retrieves the Admin-scoped CSRF token.
     */
    public static function csrfToken(): string
    {
        $session = self::session();
        $session->start();
        $token = $session->get(self::SESSION_CSRF_KEY);

        if (!is_string($token) || strlen($token) < 32) {
            $token = bin2hex(random_bytes(32));
            $session->set(self::SESSION_CSRF_KEY, $token);
        }

        return $token;
    }

    public static function rotateCsrfToken(): string
    {
        $session = self::session();
        $session->start();
        $token = bin2hex(random_bytes(32));
        $session->set(self::SESSION_CSRF_KEY, $token);
        return $token;
    }

    public static function verifyCsrfToken(?string $token): bool
    {
        $session = self::session();
        $session->start();
        $expected = $session->get(self::SESSION_CSRF_KEY);

        if (!is_string($expected) || $expected === '' || !is_string($token) || $token === '') {
            return false;
        }

        return hash_equals($expected, $token);
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_token" value="'
            . htmlspecialchars(self::csrfToken(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            . '">';
    }

    /**
     * Authenticates an admin against the `admins` table.
     *
     * @return array{
     *   success: bool,
     *   status_code: int,
     *   message: string,
     *   redirect?: string,
     *   rate_limited?: bool,
     *   retry_after?: int,
     *   admin?: array<string, mixed>
     * }
     */
    public static function login(
        string $email,
        string $password,
        string $ipAddress = '',
        ?AdminRepository $repository = null,
        ?LoginRateLimiter $rateLimiter = null
    ): array {
        self::startSession();

        $cleanEmail = trim($email);
        $cleanPassword = (string) $password;
        $resolvedIp = $ipAddress !== '' ? $ipAddress : self::resolveClientIp();

        if ($cleanEmail === '' || $cleanPassword === '') {
            return [
                'success' => false,
                'status_code' => 422,
                'message' => 'Please enter both email address and password.',
            ];
        }

        if (!filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'status_code' => 401,
                'message' => 'Invalid email or password.',
            ];
        }

        $limiter = $rateLimiter ?? new LoginRateLimiter();
        $accountKey = LoginRateLimiter::keyFor($cleanEmail, $resolvedIp);
        $ipKey = LoginRateLimiter::ipKeyFor($resolvedIp);

        if ($limiter->tooManyAttempts($accountKey) || $limiter->tooManyAttempts($ipKey, 15)) {
            $retryAfter = max($limiter->availableIn($accountKey), $limiter->availableIn($ipKey));
            $minutes = max(1, (int) ceil($retryAfter / 60));

            return [
                'success' => false,
                'status_code' => 429,
                'rate_limited' => true,
                'retry_after' => $retryAfter,
                'message' => sprintf(
                    'Too many failed login attempts. Please wait %d minute%s before trying again.',
                    $minutes,
                    $minutes === 1 ? '' : 's'
                ),
            ];
        }

        try {
            $repo = $repository ?? self::defaultRepository();
            $admin = $repo->findByEmail($cleanEmail);

            if (!$admin instanceof Admin) {
                password_verify($cleanPassword, self::DUMMY_HASH);
                $limiter->hit($accountKey);
                $limiter->hit($ipKey);

                return [
                    'success' => false,
                    'status_code' => 401,
                    'message' => 'Invalid email or password.',
                ];
            }

            if (!password_verify($cleanPassword, $admin->passwordHash)) {
                $limiter->hit($accountKey);
                $limiter->hit($ipKey);

                return [
                    'success' => false,
                    'status_code' => 401,
                    'message' => 'Invalid email or password.',
                ];
            }

            if (!$admin->isActive()) {
                $limiter->hit($accountKey);

                return [
                    'success' => false,
                    'status_code' => 403,
                    'message' => 'Your administrator account is inactive. Access has been disabled.',
                ];
            }

            $policy = new AdminPolicy();
            if (!$policy->allows('admin.access', $admin)) {
                $limiter->hit($accountKey);

                return [
                    'success' => false,
                    'status_code' => 403,
                    'message' => 'You do not have permission to access the admin panel.',
                ];
            }

            // Successful login: clear rate limits, regenerate session ID, rotate CSRF token
            $limiter->clear($accountKey);
            $limiter->clear($ipKey);

            $session = self::session();
            $session->regenerate(true);
            self::rotateCsrfToken();

            $session->set(self::SESSION_KEY, [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => $admin->role,
                'status' => $admin->status,
                'logged_in_at' => time(),
            ]);

            $repo->touchLastLogin($admin->id);

            return [
                'success' => true,
                'status_code' => 200,
                'message' => 'Welcome back, ' . $admin->name . '.',
                'redirect' => 'index.php',
                'admin' => $admin->toSafeArray(),
            ];
        } catch (\Throwable $e) {
            if (function_exists('app_logger')) {
                app_logger()->exception($e, ['context' => 'AdminAuthService::login']);
            }

            return [
                'success' => false,
                'status_code' => 500,
                'message' => 'Unable to process sign in at this moment. Please try again shortly.',
            ];
        }
    }

    /**
     * Checks whether a verified, active, authorized admin is currently signed in.
     */
    public static function check(?AdminRepository $repository = null): bool
    {
        return self::admin($repository) !== null;
    }

    /**
     * Returns the currently authenticated Admin model verified against DB status, or null.
     */
    public static function admin(?AdminRepository $repository = null): ?Admin
    {
        $session = self::session();
        $session->start();

        $payload = $session->get(self::SESSION_KEY);
        if (!is_array($payload) || empty($payload['id'])) {
            return null;
        }

        $adminId = (int) $payload['id'];
        if ($adminId <= 0) {
            self::clearAdminPayload();
            return null;
        }

        try {
            $repo = $repository ?? self::defaultRepository();
            $admin = $repo->findById($adminId);

            if (!$admin instanceof Admin || !$admin->isActive()) {
                self::clearAdminPayload();
                return null;
            }

            $policy = new AdminPolicy();
            if (!$policy->allows('admin.access', $admin)) {
                self::clearAdminPayload();
                return null;
            }

            return $admin;
        } catch (\Throwable) {
            return null;
        }
    }

    public static function id(?AdminRepository $repository = null): ?int
    {
        $admin = self::admin($repository);
        return $admin?->id;
    }

    /**
     * Destroys only the Admin session without affecting any storefront customer session.
     */
    public static function logout(): void
    {
        $session = self::session();
        $session->start();

        self::clearAdminPayload();
        $session->remove(self::SESSION_CSRF_KEY);

        // Preserve any customer keys if running together inside single-process CLI tests
        $hasCustomerKeys = isset($_SESSION[AuthService::SESSION_USER_ID])
            || isset($_SESSION[AuthService::SESSION_IS_LOGGED_IN]);

        if (!$hasCustomerKeys) {
            $_SESSION = [];

            if (PHP_SAPI !== 'cli' && ini_get('session.use_cookies') && !headers_sent()) {
                $params = session_get_cookie_params();
                $cookieOpts = $session->getCookieOptions();
                setcookie(
                    session_name(),
                    '',
                    [
                        'expires' => time() - 42000,
                        'path' => $params['path'] ?? $cookieOpts['path'],
                        'domain' => $params['domain'] ?? $cookieOpts['domain'],
                        'secure' => (bool) ($params['secure'] ?? $cookieOpts['secure']),
                        'httponly' => (bool) ($params['httponly'] ?? $cookieOpts['httponly']),
                        'samesite' => $cookieOpts['samesite'],
                    ]
                );
            }

            if (session_status() === PHP_SESSION_ACTIVE) {
                session_unset();
                @session_destroy();
            }
        }
    }

    private static function clearAdminPayload(): void
    {
        $session = self::session();
        $session->remove(self::SESSION_KEY);
    }

    private static function defaultRepository(): AdminRepository
    {
        $app = Application::getInstance();
        if ($app instanceof Application) {
            /** @var Connection $connection */
            $connection = $app->make(Connection::class);
            return new AdminRepository($connection);
        }

        if (function_exists('app_bootstrap')) {
            $booted = app_bootstrap(false);
            /** @var Connection $connection */
            $connection = $booted->make(Connection::class);
            return new AdminRepository($connection);
        }

        throw new \RuntimeException('Application database container is not initialized.');
    }

    private static function resolveClientIp(): string
    {
        return (string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
    }
}
