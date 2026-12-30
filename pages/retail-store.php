<?php
/**
 * Page: Flagship Atelier & Retail Showroom – JARWAYA JEWELS
 * Verified Showroom Showcase (No multi-store DB table exists; only Karachi Atelier)
 */

require_once __DIR__ . '/../includes/config.php';
$base_path = '../';
$page_title = 'Karachi Flagship Boutique & Atelier – JARWAYA JEWELS';
$body_class = 'page page-retail-store page-home-luxury page-luxury-sub';
$current_page = 'retail-store';
$page_css = ['home-luxury.css?v=6', 'pages-luxury.css?v=1'];
$page_scripts = ['home-luxury.js?v=1'];

require_once __DIR__ . '/../includes/header.php';
?>

<main id="main-content" class="site-main">
    <!-- Hero -->
    <section class="lp-hero is-navy" aria-label="Showroom Header">
        <div class="lp-hero-bg" style="background-image: url('<?= $base_path ?>assets/images/home-luxury/promo-ethnic.jpg');" aria-hidden="true"></div>
        <div class="lp-hero-scrim" aria-hidden="true"></div>
        <div class="lp-container">
            <div class="lp-hero-inner hl-reveal">
                <span class="lp-eyebrow">Boutique &amp; Private Consultations</span>
                <h1 class="lp-hero-title">The Karachi Flagship Atelier</h1>
                <p class="lp-hero-sub">Experience the luminous craftsmanship and tactile finish of JARWAYA JEWELS in person at our Gulistan-e-Jauhar showroom.</p>
            </div>
        </div>
    </section>

    <!-- Flagship Showroom Details & Gallery -->
    <section class="lp-contact-band" aria-label="Showroom Location and Hours">
        <div class="lp-container">
            <div class="lp-contact-grid">
                <aside class="lp-contact-sidebar hl-reveal">
                    <h2>Visit the Atelier</h2>
                    <p class="lp-contact-lead">Walk-in guests are welcome during regular salon hours, or reserve an individual styling viewing with our concierge team.</p>

                    <div class="lp-info-list">
                        <div class="lp-info-row">
                            <span class="lp-info-icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
                            <div>
                                <strong>Boutique Address</strong>
                                <p><?= e(defined('SITE_ADDRESS') ? SITE_ADDRESS : 'Bismillah Tower, Gulistan-e-Jauhar, Block 10, Karachi, Pakistan.') ?></p>
                            </div>
                        </div>

                        <div class="lp-info-row">
                            <span class="lp-info-icon" aria-hidden="true"><i class="far fa-clock"></i></span>
                            <div>
                                <strong>Visiting Hours</strong>
                                <p>Monday &ndash; Saturday: 11:00 AM &ndash; 8:00 PM (PKT)<br>Sunday: By Prior Appointment Only</p>
                            </div>
                        </div>

                        <div class="lp-info-row">
                            <span class="lp-info-icon" aria-hidden="true"><i class="fas fa-phone-alt"></i></span>
                            <div>
                                <strong>Concierge Line</strong>
                                <a href="tel:<?= e(defined('SITE_PHONE_HREF') ? SITE_PHONE_HREF : '+923180258106') ?>"><?= e(defined('SITE_PHONE') ? SITE_PHONE : '+92 318 0258106') ?></a>
                            </div>
                        </div>

                        <div class="lp-info-row">
                            <span class="lp-info-icon" aria-hidden="true"><i class="far fa-envelope"></i></span>
                            <div>
                                <strong>Appointments</strong>
                                <a href="mailto:<?= e(defined('SITE_EMAIL') ? SITE_EMAIL : 'concierge@jarwayajewels.com') ?>"><?= e(defined('SITE_EMAIL') ? SITE_EMAIL : 'concierge@jarwayajewels.com') ?></a>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 28px; display: flex; flex-wrap: wrap; gap: 12px;">
                        <a href="<?= $base_path ?>pages/contact.php" class="hl-btn-champagne">Request Private Viewing &rarr;</a>
                        <a href="<?= $base_path ?>shop/index.php" class="hl-btn-outline">Browse Online</a>
                    </div>
                </aside>

                <!-- Showroom Visual Gallery -->
                <div style="display: grid; gap: 24px;">
                    <div style="border-radius: 16px; overflow: hidden; border: 1px solid rgba(33,21,15,0.16); box-shadow: 0 24px 48px rgba(27,17,12,0.14);">
                        <img src="<?= $base_path ?>assets/images/2020/10/05-1.jpg" alt="JARWAYA JEWELS Karachi Atelier" style="width: 100%; aspect-ratio: 16 / 11; object-fit: cover; display: block;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div style="border-radius: 12px; overflow: hidden; border: 1px solid rgba(33,21,15,0.14);">
                            <img src="<?= $base_path ?>assets/images/home-luxury/promo-gift.jpg" alt="Gift Presentation at Karachi Atelier" style="width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block;">
                        </div>
                        <div style="border-radius: 12px; overflow: hidden; border: 1px solid rgba(33,21,15,0.14);">
                            <img src="<?= $base_path ?>assets/images/home-luxury/promo-ethnic.jpg" alt="Heritage Craft Display" style="width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
