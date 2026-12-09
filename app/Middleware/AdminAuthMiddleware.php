<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Models\Admin;
use App\Policies\AdminPolicy;
use App\Repositories\AdminRepository;
use App\Services\AdminAuthService;
use Core\Contracts\MiddlewareInterface;
use Core\Http\Request;
use Core\Http\Response;

/**
 * Admin Authentication & Role-Based Authorization Middleware.
 * Protects admin endpoints and procedural admin panel pages.
 */
final class AdminAuthMiddleware implements MiddlewareInterface
{
    /** @var list<string> */
    private array $allowedRoles;

    /**
     * @param list<string> $allowedRoles
     */
    public function __construct(
        array $allowedRoles = ['admin', 'super_admin'],
        private readonly string $ability = 'admin.access',
        private readonly string $loginUrl = 'login.php'
    ) {
        $this->allowedRoles = $allowedRoles;
    }

    public function handle(Request $request, callable $next): Response
    {
        $admin = AdminAuthService::admin();
        if (!$admin instanceof Admin) {
            if ($request->expectsJson()) {
                return Response::json([
                    'success' => false,
                    'message' => 'Admin authentication required.',
                ], 401);
            }

            return Response::redirect($this->loginUrl);
        }

        $policy = new AdminPolicy();
        if (!$policy->allows($this->ability, $admin, ['required_roles' => $this->allowedRoles])) {
            if ($request->expectsJson()) {
                return Response::json([
                    'success' => false,
                    'message' => 'Forbidden: insufficient administrator privileges.',
                ], 403);
            }

            return Response::html('<h1>403 Forbidden</h1><p>Insufficient administrator privileges.</p>', 403);
        }

        return $next($request);
    }

    /**
     * Enforces admin authentication + role authorization on procedural `/admin/*.php` scripts.
     *
     * @param string|list<string> $allowedRoles
     */
    public static function requireAdmin(
        string|array $allowedRoles = ['admin', 'super_admin'],
        string $ability = 'admin.access',
        string $loginUrl = 'login.php',
        ?AdminRepository $repository = null
    ): Admin {
        self::sendSecurityHeaders();

        $admin = AdminAuthService::admin($repository);
        $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (isset($_SERVER['HTTP_ACCEPT'])
                && str_contains(strtolower((string) $_SERVER['HTTP_ACCEPT']), 'application/json'));

        if (!$admin instanceof Admin) {
            if ($isAjax) {
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'Admin authentication required.']);
                exit;
            }

            if (!headers_sent()) {
                $target = $loginUrl . (str_contains($loginUrl, '?') ? '&' : '?') . 'auth_required=1';
                header('Location: ' . $target, true, 302);
            }
            exit;
        }

        $policy = new AdminPolicy();
        if (!$policy->allows($ability, $admin, ['required_roles' => (array) $allowedRoles])) {
            http_response_code(403);
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'Forbidden: insufficient administrator privileges.']);
                exit;
            }

            echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>403 Forbidden</title></head>'
                . '<body style="font-family:sans-serif;padding:48px;text-align:center;background:#FAF8F5;color:#051F34;">'
                . '<h1>403 Forbidden</h1>'
                . '<p>You do not have permission to access this administrative area.</p>'
                . '<p><a href="' . htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') . '">Return to Admin Login</a></p>'
                . '</body></html>';
            exit;
        }

        return $admin;
    }

    public static function sendSecurityHeaders(): void
    {
        if (PHP_SAPI === 'cli' || headers_sent()) {
            return;
        }

        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
    }
}
