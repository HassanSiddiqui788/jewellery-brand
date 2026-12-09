<?php
/**
 * Admin Page: POST-only CSRF-Protected Logout Handler
 */

declare(strict_types=1);

define('ADMIN_PUBLIC_PAGE', true);
require_once __DIR__ . '/includes/config.php';

use App\Middleware\AdminAuthMiddleware;
use App\Services\AdminAuthService;

AdminAuthMiddleware::sendSecurityHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    $isAuthenticated = AdminAuthService::check();
    ?>
    <!DOCTYPE html>
    <html lang="en-US">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Sign Out – <?= e_admin(ADMIN_SITE_NAME) ?> Admin</title>
        <link rel="icon" href="../assets/images/favicons/cropped-favicon-32x32.png?v=2" sizes="32x32" type="image/png" />
        <link rel="stylesheet" href="../assets/css/montserrat.css" media="all" />
        <link rel="stylesheet" href="../assets/css/sortsmillgoudy.css" media="all" />
        <link rel="stylesheet" href="../assets/css/all.min.css" media="all" />
        <link rel="stylesheet" href="assets/css/admin.css" media="all" />
    </head>
    <body style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; background-color: var(--color-cream);">
        <div class="admin-card" style="max-width: 460px; width: 100%; padding: 42px 34px; text-align: center; border-top: 3px solid var(--color-accent);">
            <img src="../assets/icons/logo.png?v=3" alt="<?= e_admin(ADMIN_SITE_NAME) ?>" style="height: 80px; width: auto; margin: 0 auto 18px; display: block;" />
            <h1 style="font-size: 24px; margin-bottom: 10px;">Confirm Sign Out</h1>
            <p style="font-size: 13.5px; color: var(--color-muted); margin-bottom: 24px;">
                For your security, signing out of the Admin Atelier requires a POST request.
            </p>
            <?php if ($isAuthenticated): ?>
                <form method="POST" action="logout.php" style="margin-bottom: 12px;">
                    <?= AdminAuthService::csrfField() ?>
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Sign Out Now
                    </button>
                </form>
                <a href="index.php" class="btn btn-outline" style="width: 100%; justify-content: center;">Return to Dashboard</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary" style="width: 100%; justify-content: center;">Go to Admin Login</a>
            <?php endif; ?>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Verify CSRF token on POST logout
$submittedToken = isset($_POST['_token']) ? (string) $_POST['_token'] : null;
if (!AdminAuthService::verifyCsrfToken($submittedToken)) {
    http_response_code(403);
    ?>
    <!DOCTYPE html>
    <html lang="en-US">
    <head>
        <meta charset="UTF-8" />
        <title>403 Forbidden – <?= e_admin(ADMIN_SITE_NAME) ?> Admin</title>
        <link rel="stylesheet" href="assets/css/admin.css" media="all" />
    </head>
    <body style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;background:#FAF8F5;">
        <div class="admin-card" style="max-width:440px;width:100%;padding:36px;text-align:center;">
            <h1 style="font-size:22px;margin-bottom:10px;">Security Token Mismatch</h1>
            <p style="font-size:13.5px;color:#6E7681;margin-bottom:20px;">Invalid or expired CSRF token. Your session was not terminated.</p>
            <a href="index.php" class="btn btn-primary">Return to Dashboard</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

AdminAuthService::logout();

if (!headers_sent()) {
    header('Location: login.php?logged_out=1', true, 302);
}
exit;
