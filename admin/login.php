<?php
/**
 * Admin Page: Dedicated Admin Sign In
 * Protected by CSRF, rate limiting, strict role check, and isolated admin session.
 */

declare(strict_types=1);

define('ADMIN_PUBLIC_PAGE', true);
require_once __DIR__ . '/includes/config.php';

use App\Middleware\AdminAuthMiddleware;
use App\Services\AdminAuthService;

AdminAuthMiddleware::sendSecurityHeaders();

// Redirect already authenticated admins directly to the dashboard
if (AdminAuthService::check()) {
    if (!headers_sent()) {
        header('Location: index.php', true, 302);
    }
    exit;
}

$errorMessage = '';
$infoMessage = '';
$oldEmail = '';

if (isset($_GET['logged_out']) && $_GET['logged_out'] === '1') {
    $infoMessage = 'You have been signed out from the Admin Atelier.';
} elseif (isset($_GET['auth_required']) && $_GET['auth_required'] === '1') {
    $infoMessage = 'Please sign in with your administrator credentials to continue.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = isset($_POST['_token']) ? (string) $_POST['_token'] : null;
    $oldEmail = trim((string) ($_POST['email'] ?? ''));

    if (!AdminAuthService::verifyCsrfToken($submittedToken)) {
        http_response_code(403);
        $errorMessage = 'Invalid or expired security token. Please refresh the page and try again.';
    } else {
        $result = AdminAuthService::login(
            (string) ($_POST['email'] ?? ''),
            (string) ($_POST['password'] ?? ''),
            (string) ($_SERVER['REMOTE_ADDR'] ?? '')
        );

        if ($result['success']) {
            if (!headers_sent()) {
                header('Location: ' . ($result['redirect'] ?? 'index.php'), true, 302);
            }
            exit;
        }

        http_response_code((int) ($result['status_code'] ?? 401));
        $errorMessage = (string) ($result['message'] ?? 'Invalid email or password.');
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Sign In – <?= e_admin(ADMIN_SITE_NAME) ?> Atelier</title>

    <link rel="shortcut icon" href="../assets/images/favicons/cropped-favicon-32x32.png?v=2" type="image/png" />
    <link rel="icon" href="../assets/images/favicons/cropped-favicon-32x32.png?v=2" sizes="32x32" type="image/png" />
    <link rel="icon" href="../assets/images/favicons/cropped-favicon-192x192.png?v=2" sizes="192x192" type="image/png" />
    <link rel="apple-touch-icon" href="../assets/images/favicons/cropped-favicon-180x180.png?v=2" />

    <link rel="stylesheet" href="../assets/css/montserrat.css" media="all" />
    <link rel="stylesheet" href="../assets/css/sortsmillgoudy.css" media="all" />
    <link rel="stylesheet" href="../assets/css/jomolhari.css" media="all" />
    <link rel="stylesheet" href="../assets/css/fontawesome.min.css" media="all" />
    <link rel="stylesheet" href="../assets/css/all.min.css" media="all" />
    <link rel="stylesheet" href="assets/css/admin.css" media="all" />
    <style>
        .admin-login-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
            background: radial-gradient(circle at top center, #FDFBF7 0%, #F4EFE6 100%);
        }
        .admin-login-card {
            width: 100%;
            max-width: 440px;
            background: #FFFFFF;
            border: 1px solid rgba(5, 31, 52, 0.08);
            border-top: 3px solid var(--color-accent, #CB9274);
            border-radius: 6px;
            box-shadow: 0 20px 50px rgba(5, 31, 52, 0.08);
            padding: 42px 36px 34px;
        }
        .admin-login-header {
            text-align: center;
            margin-bottom: 28px;
        }
        .admin-login-logo {
            height: 88px;
            width: auto;
            margin: 0 auto 14px;
            display: block;
            object-fit: contain;
        }
        .admin-login-badge {
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2.4px;
            text-transform: uppercase;
            color: var(--color-accent, #CB9274);
            margin-bottom: 6px;
        }
        .admin-login-title {
            font-family: var(--font-display, 'Sorts Mill Goudy', Georgia, serif);
            font-size: 28px;
            font-weight: 400;
            color: var(--color-primary, #051F34);
            margin: 0 0 8px;
        }
        .admin-login-subtitle {
            font-size: 13px;
            color: var(--color-muted, #6E7681);
            margin: 0;
            line-height: 1.5;
        }
        .admin-login-field {
            margin-bottom: 18px;
        }
        .admin-login-field label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--color-primary, #051F34);
            margin-bottom: 7px;
        }
        .admin-login-input-wrap {
            position: relative;
        }
        .admin-login-input {
            width: 100%;
            height: 44px;
            padding: 10px 14px;
            border: 1px solid rgba(5, 31, 52, 0.16);
            border-radius: 4px;
            font-family: inherit;
            font-size: 14px;
            color: var(--color-primary, #051F34);
            background: #FFFFFF;
            box-sizing: border-box;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .admin-login-input:focus {
            outline: none;
            border-color: var(--color-accent, #CB9274);
            box-shadow: 0 0 0 3px rgba(203, 146, 116, 0.16);
        }
        .admin-pwd-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #7D8590;
            cursor: pointer;
            padding: 4px;
            font-size: 14px;
        }
        .admin-pwd-toggle:hover {
            color: var(--color-primary, #051F34);
        }
        .admin-login-submit {
            width: 100%;
            height: 46px;
            margin-top: 6px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            justify-content: center;
        }
        .admin-login-footer {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid rgba(5, 31, 52, 0.08);
            text-align: center;
            font-size: 12px;
        }
        .admin-login-footer a {
            color: var(--color-muted, #6E7681);
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .admin-login-footer a:hover {
            color: var(--color-accent, #CB9274);
        }
    </style>
</head>
<body class="admin-login-shell">
    <main class="admin-login-card" role="main">
        <header class="admin-login-header">
            <img src="../assets/icons/logo.png?v=3" alt="<?= e_admin(ADMIN_SITE_NAME) ?>" class="admin-login-logo" />
            <span class="admin-login-badge"><?= e_admin(ADMIN_BRAND_SUBTITLE) ?></span>
            <h1 class="admin-login-title">Administrator Sign In</h1>
            <p class="admin-login-subtitle">Authorized personnel only. Protected by role-based access control.</p>
        </header>

        <?php if ($errorMessage !== ''): ?>
            <div class="admin-alert admin-alert-error" role="alert" style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
                <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                <span><?= e_admin($errorMessage) ?></span>
            </div>
        <?php elseif ($infoMessage !== ''): ?>
            <div class="admin-alert admin-alert-info" role="status" style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px; background: rgba(5,31,52,0.05); border: 1px solid rgba(5,31,52,0.14); color: #051F34; padding: 12px 14px; border-radius: 4px; font-size: 13px;">
                <i class="fas fa-info-circle" aria-hidden="true" style="color: var(--color-accent);"></i>
                <span><?= e_admin($infoMessage) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" novalidate autocomplete="on">
            <?= AdminAuthService::csrfField() ?>

            <div class="admin-login-field">
                <label for="admin-email">Email Address</label>
                <div class="admin-login-input-wrap">
                    <input
                        type="email"
                        id="admin-email"
                        name="email"
                        class="admin-login-input"
                        placeholder="admin@example.com"
                        value="<?= e_admin($oldEmail) ?>"
                        required
                        autocomplete="username"
                        autofocus
                    />
                </div>
            </div>

            <div class="admin-login-field">
                <label for="admin-password">Password</label>
                <div class="admin-login-input-wrap">
                    <input
                        type="password"
                        id="admin-password"
                        name="password"
                        class="admin-login-input"
                        placeholder="Enter administrator password"
                        style="padding-right: 40px;"
                        required
                        autocomplete="current-password"
                    />
                    <button type="button" id="toggleAdminPwd" class="admin-pwd-toggle" aria-label="Toggle password visibility">
                        <i class="far fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary admin-login-submit">
                <i class="fas fa-lock" aria-hidden="true"></i> Sign In to Atelier
            </button>
        </form>

        <footer class="admin-login-footer">
            <a href="../index.php"><i class="fas fa-arrow-left" style="margin-right: 6px;" aria-hidden="true"></i>Return to Storefront</a>
        </footer>
    </main>

    <script>
        (function () {
            var toggle = document.getElementById('toggleAdminPwd');
            var input = document.getElementById('admin-password');
            if (!toggle || !input) return;
            toggle.addEventListener('click', function () {
                var isPwd = input.type === 'password';
                input.type = isPwd ? 'text' : 'password';
                var icon = toggle.querySelector('i');
                if (icon) {
                    icon.className = isPwd ? 'far fa-eye-slash' : 'far fa-eye';
                }
            });
        })();
    </script>
</body>
</html>
