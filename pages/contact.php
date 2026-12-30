<?php
/**
 * Page: Contact Us – JARWAYA JEWELS
 * Luxury Concierge & Client Advisory Services
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$base_path = '../';
$page_title = 'Client Concierge & Contact – JARWAYA JEWELS';
$body_class = 'page page-contact page-home-luxury page-luxury-sub';
$current_page = 'contact';
$page_css = ['home-luxury.css?v=6', 'pages-luxury.css?v=1'];
$page_scripts = ['home-luxury.js?v=1'];

$sessionMgr = $GLOBALS['__app_session'] ?? null;
if (!($sessionMgr instanceof \Core\Session\SessionManager)) {
    try {
        $appInst = \Core\Application::getInstance();
        if ($appInst) {
            $sessionMgr = $appInst->session();
        }
    } catch (\Throwable $e) {}
}
$csrfToken = ($sessionMgr instanceof \Core\Session\SessionManager) ? $sessionMgr->csrfToken() : '';

$errors = [];
$successMessage = '';
$old = [
    'name'    => '',
    'email'   => '',
    'phone'   => '',
    'subject' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = (string) ($_POST['csrf_token'] ?? '');
    $csrfValid = ($sessionMgr instanceof \Core\Session\SessionManager)
        ? $sessionMgr->verifyCsrfToken($submittedToken)
        : true;

    $old['name']    = trim((string) ($_POST['name'] ?? ''));
    $old['email']   = trim((string) ($_POST['email'] ?? ''));
    $old['phone']   = trim((string) ($_POST['phone'] ?? ''));
    $old['subject'] = trim((string) ($_POST['subject'] ?? ''));
    $old['message'] = trim((string) ($_POST['message'] ?? ''));

    if (!$csrfValid) {
        $errors['form'] = 'Security session expired. Please refresh and submit again.';
    }
    if ($old['name'] === '' || mb_strlen($old['name']) < 2) {
        $errors['name'] = 'Please enter your full name.';
    }
    if ($old['email'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please provide a valid email address.';
    }
    if ($old['phone'] !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $old['phone'])) {
        $errors['phone'] = 'Please enter a valid contact number or leave blank.';
    }
    if ($old['subject'] === '') {
        $errors['subject'] = 'Please add a brief subject for your inquiry.';
    }
    if ($old['message'] === '' || mb_strlen($old['message']) < 10) {
        $errors['message'] = 'Please share a few more details (at least 10 characters).';
    }

    if (empty($errors)) {
        $logDir = __DIR__ . '/../storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }
        $record = [
            'submitted_at' => date('c'),
            'name'         => $old['name'],
            'email'        => $old['email'],
            'phone'        => $old['phone'],
            'subject'      => $old['subject'],
            'message'      => $old['message'],
            'ip'           => (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
        ];
        $saved = @file_put_contents(
            $logDir . '/contact_inquiries.jsonl',
            json_encode($record, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );
        if ($saved !== false) {
            $successMessage = 'Thank you, ' . $old['name'] . '. Your message has been recorded with our Client Concierge. We will respond during advisory hours.';
            $old = ['name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];
        } else {
            $errors['form'] = 'Unable to record your message right now. Please contact us directly by email or phone.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<main id="main-content" class="site-main">
    <!-- Hero Section -->
    <section class="lp-hero" aria-label="Client Concierge Header">
        <div class="lp-hero-bg" style="background-image: url('<?= $base_path ?>assets/images/home-luxury/hero-western-silver.jpg');" aria-hidden="true"></div>
        <div class="lp-hero-scrim" aria-hidden="true"></div>
        <div class="lp-container">
            <div class="lp-hero-inner hl-reveal">
                <span class="lp-eyebrow">Private Client Services</span>
                <h1 class="lp-hero-title">Client Concierge</h1>
                <p class="lp-hero-sub">Whether you are inquiring about an upcoming order, gifting guidance, or sizing preferences, our boutique advisors are pleased to assist.</p>
            </div>
        </div>
    </section>

    <!-- Contact Split Section -->
    <section class="lp-contact-band" aria-label="Contact Details and Inquiry Form">
        <div class="lp-container">
            <div class="lp-contact-grid">
                <!-- Left: Dark Navy-Espresso Advisory Panel -->
                <aside class="lp-contact-sidebar hl-reveal">
                    <h2>Direct Advisory</h2>
                    <p class="lp-contact-lead">Connect with our Karachi-based concierge team for product sizing, Cash on Delivery inquiries, and gifting assistance across Pakistan.</p>

                    <div class="lp-info-list">
                        <div class="lp-info-row">
                            <span class="lp-info-icon" aria-hidden="true"><i class="fas fa-phone-alt"></i></span>
                            <div>
                                <strong>Telephone &amp; WhatsApp</strong>
                                <a href="tel:<?= e(defined('SITE_PHONE_HREF') ? SITE_PHONE_HREF : '+923180258106') ?>"><?= e(defined('SITE_PHONE') ? SITE_PHONE : '+92 318 0258106') ?></a>
                            </div>
                        </div>

                        <div class="lp-info-row">
                            <span class="lp-info-icon" aria-hidden="true"><i class="far fa-envelope"></i></span>
                            <div>
                                <strong>Electronic Mail</strong>
                                <a href="mailto:<?= e(defined('SITE_EMAIL') ? SITE_EMAIL : 'concierge@jarwayajewels.com') ?>"><?= e(defined('SITE_EMAIL') ? SITE_EMAIL : 'concierge@jarwayajewels.com') ?></a>
                            </div>
                        </div>

                        <div class="lp-info-row">
                            <span class="lp-info-icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
                            <div>
                                <strong>Karachi Atelier Showroom</strong>
                                <p><?= e(defined('SITE_ADDRESS') ? SITE_ADDRESS : 'Bismillah Tower, Gulistan-e-Jauhar, Block 10, Karachi, Pakistan.') ?></p>
                            </div>
                        </div>

                        <div class="lp-info-row">
                            <span class="lp-info-icon" aria-hidden="true"><i class="far fa-clock"></i></span>
                            <div>
                                <strong>Concierge Hours</strong>
                                <p>Monday &ndash; Friday: 10:00 AM &ndash; 7:00 PM (PKT)<br>Saturday: 11:00 AM &ndash; 5:00 PM (PKT)</p>
                            </div>
                        </div>
                    </div>

                    <div class="lp-social-strip" aria-label="Social Media">
                        <a href="<?= $base_path ?>pages/retail-store.php" class="lp-social-btn" aria-label="Showroom Location" title="Showroom Details"><i class="fas fa-store"></i></a>
                        <a href="<?= $base_path ?>shop/collections/index.php" class="lp-social-btn" aria-label="Explore Collections" title="Explore Collections"><i class="far fa-gem"></i></a>
                        <a href="<?= $base_path ?>pages/faq.php" class="lp-social-btn" aria-label="Frequently Asked Questions" title="FAQ"><i class="far fa-question-circle"></i></a>
                    </div>
                </aside>

                <!-- Right: Contact Form Card -->
                <div class="lp-contact-card hl-reveal">
                    <h2>Send a Message</h2>
                    <p style="font-size: 13.5px; color: var(--hl-ink-muted); margin: 0 0 26px 0; line-height: 1.6;">Share your inquiry below. Fields marked * are required.</p>

                    <?php if ($successMessage !== ''): ?>
                        <div class="lp-alert is-success" role="status">
                            <i class="fas fa-check-circle" aria-hidden="true" style="margin-top: 2px;"></i>
                            <span><?= e($successMessage) ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors['form'])): ?>
                        <div class="lp-alert is-error" role="alert">
                            <i class="fas fa-exclamation-circle" aria-hidden="true" style="margin-top: 2px;"></i>
                            <span><?= e($errors['form']) ?></span>
                        </div>
                    <?php endif; ?>

                    <form action="<?= $base_path ?>pages/contact.php" method="post" novalidate>
                        <?php if ($csrfToken !== ''): ?>
                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <?php endif; ?>

                        <div class="lp-form-row">
                            <div class="lp-form-group">
                                <label for="contact-name" class="lp-form-label">Full Name *</label>
                                <input type="text" id="contact-name" name="name" required
                                       class="lp-form-input <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                       placeholder="e.g. Ayesha Khan" value="<?= e($old['name']) ?>">
                                <?php if (isset($errors['name'])): ?>
                                    <div class="lp-field-error"><?= e($errors['name']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="lp-form-group">
                                <label for="contact-email" class="lp-form-label">Email Address *</label>
                                <input type="email" id="contact-email" name="email" required
                                       class="lp-form-input <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                       placeholder="e.g. ayesha@example.com" value="<?= e($old['email']) ?>">
                                <?php if (isset($errors['email'])): ?>
                                    <div class="lp-field-error"><?= e($errors['email']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="lp-form-row">
                            <div class="lp-form-group">
                                <label for="contact-phone" class="lp-form-label">Phone / WhatsApp</label>
                                <input type="tel" id="contact-phone" name="phone"
                                       class="lp-form-input <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                                       placeholder="e.g. +92 318 0258106" value="<?= e($old['phone']) ?>">
                                <?php if (isset($errors['phone'])): ?>
                                    <div class="lp-field-error"><?= e($errors['phone']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="lp-form-group">
                                <label for="contact-subject" class="lp-form-label">Subject *</label>
                                <input type="text" id="contact-subject" name="subject" required
                                       class="lp-form-input <?= isset($errors['subject']) ? 'is-invalid' : '' ?>"
                                       placeholder="e.g. Order Inquiry / Styling Advice" value="<?= e($old['subject']) ?>">
                                <?php if (isset($errors['subject'])): ?>
                                    <div class="lp-field-error"><?= e($errors['subject']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="lp-form-group">
                            <label for="contact-message" class="lp-form-label">Your Message *</label>
                            <textarea id="contact-message" name="message" rows="5" required
                                      class="lp-form-input <?= isset($errors['message']) ? 'is-invalid' : '' ?>"
                                      placeholder="How may our client concierge assist you?"><?= e($old['message']) ?></textarea>
                            <?php if (isset($errors['message'])): ?>
                                <div class="lp-field-error"><?= e($errors['message']) ?></div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="hl-btn-champagne" style="border: none; cursor: pointer;">
                            <span>Send Message</span>
                            <i class="fas fa-arrow-right" aria-hidden="true" style="font-size: 11px;"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
