<?php
/**
 * Global Unified Dynamic Footer Component
 * Single Source of Truth used across every public page.
 */
$base_path = function_exists('resolve_base_path') ? resolve_base_path($base_path ?? null) : ($base_path ?? './');
$footer_categories = function_exists('get_catalog_categories') ? get_catalog_categories() : [];
$footer_site_name = defined('SITE_NAME') ? SITE_NAME : 'JARWAYA JEWELS';
$footer_logo_url = $base_path . (defined('SITE_LOGO_PATH') ? e(SITE_LOGO_PATH) : 'assets/icons/logo-luxury.png?v=4');
$footer_phone = defined('SITE_PHONE') ? SITE_PHONE : '+92 318 0258106';
$footer_phone_href = defined('SITE_PHONE_HREF') ? SITE_PHONE_HREF : '+923180258106';
$footer_email = defined('SITE_EMAIL') ? SITE_EMAIL : 'concierge@jarwayajewels.com';
$footer_address = defined('SITE_ADDRESS') ? SITE_ADDRESS : 'Bismillah Tower, Gulistan-e-Jauhar, Block 10, Karachi, Pakistan.';
$footer_hours = defined('SITE_HOURS') ? SITE_HOURS : 'Mon&ndash;Fri: 10:00 AM &ndash; 7:00 PM<br>Saturday: 11:00 AM &ndash; 5:00 PM (PKT)';
?>
        </div><!-- /#main-content -->
    </div><!-- /#page -->

    <!-- =====================================================================
         Universal Dynamic Luxury Footer Component
         ===================================================================== -->
    <footer id="main-footer" class="main-footer site-footer">
        <div class="site-container">
            <!-- Brand Logo -->
            <div class="footer-logo-wrap">
                <a href="<?= $base_path ?>index.php" aria-label="<?= e($footer_site_name) ?> Home">
                    <img width="120" height="120" src="<?= $footer_logo_url ?>" alt="<?= e($footer_site_name) ?>" class="footer-logo-img">
                </a>
            </div>

            <!-- Dynamic 4-Column Navigation -->
            <div class="footer-columns-container hl-footer-grid-4">
                <!-- Column 1: About -->
                <div class="footer-col">
                    <h5 class="footer-col-title">About</h5>
                    <ul class="footer-nav-list">
                        <li><a href="<?= $base_path ?>pages/about.php">Our Atelier Story</a></li>
                        <li><a href="<?= $base_path ?>blog/index.php">Editorial Journal</a></li>
                        <li><a href="<?= $base_path ?>pages/retail-store.php">Boutique Location</a></li>
                        <li><a href="<?= $base_path ?>pages/contact.php">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Column 2: Dynamic Database Collections -->
                <div class="footer-col">
                    <h5 class="footer-col-title">Collections</h5>
                    <ul class="footer-nav-list">
                        <li><a href="<?= $base_path ?>shop/index.php">Shop All</a></li>
                        <li><a href="<?= $base_path ?>shop/collections/index.php">Curated Collections</a></li>
                        <?php foreach ($footer_categories as $footerCat): ?>
                            <li><a href="<?= e(category_url((string)($footerCat->slug ?? ''))) ?>"><?= e((string)($footerCat->name ?? '')) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Column 3: Client Care -->
                <div class="footer-col">
                    <h5 class="footer-col-title">Client Care</h5>
                    <ul class="footer-nav-list">
                        <li><a href="<?= $base_path ?>pages/shipping.php">Insured Delivery</a></li>
                        <li><a href="<?= $base_path ?>pages/returns.php">Returns &amp; Exchanges</a></li>
                        <li><a href="<?= $base_path ?>pages/faq.php">FAQ</a></li>
                        <li><a href="<?= $base_path ?>pages/privacy-policy.php">Privacy Policy</a></li>
                        <li><a href="<?= $base_path ?>pages/terms.php">Terms &amp; Conditions</a></li>
                    </ul>
                </div>

                <!-- Column 4: Dynamic Concierge Contact -->
                <div class="footer-col">
                    <h5 class="footer-col-title">Concierge</h5>
                    <p class="hl-footer-contact-line"><a href="tel:<?= e($footer_phone_href) ?>"><?= e($footer_phone) ?></a></p>
                    <p class="hl-footer-contact-line"><a href="mailto:<?= e($footer_email) ?>"><?= e($footer_email) ?></a></p>
                    <p class="hl-footer-contact-line"><?= e($footer_address) ?></p>
                    <p class="hl-footer-contact-line"><?= $footer_hours ?></p>
                </div>
            </div>
        </div>

        <!-- Luxury Decorative Typography Banner -->
        <div class="footer-marquee-top">
            <div class="footer-marquee-track">
                <span class="footer-marquee-text">Timeless Craftsmanship &bull; Hand Finished Luxury &bull; Bespoke Elegance &bull;&nbsp;</span>
                <span class="footer-marquee-text" aria-hidden="true">Timeless Craftsmanship &bull; Hand Finished Luxury &bull; Bespoke Elegance &bull;&nbsp;</span>
            </div>
        </div>

        <!-- Centered Social Icons -->
        <div class="footer-social-wrap">
            <div class="footer-social-icons">
                <a href="<?= $base_path ?>pages/contact.php" aria-label="Instagram" class="footer-social-link">
                    <i class="fab fa-instagram" aria-hidden="true"></i>
                </a>
                <a href="<?= $base_path ?>pages/contact.php" aria-label="Facebook" class="footer-social-link">
                    <i class="fab fa-facebook" aria-hidden="true"></i>
                </a>
                <a href="<?= $base_path ?>shop/collections/index.php" aria-label="Collections" class="footer-social-link">
                    <i class="far fa-gem" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <div class="footer-marquee-bottom">
            <div class="footer-marquee-track footer-marquee-track-reverse">
                <span class="footer-marquee-text">Curated Collections &bull; Pure Distinction &bull; Radiant Heirlooms &bull;&nbsp;</span>
                <span class="footer-marquee-text" aria-hidden="true">Curated Collections &bull; Pure Distinction &bull; Radiant Heirlooms &bull;&nbsp;</span>
            </div>
        </div>

        <!-- Dynamic Copyright Bottom Bar -->
        <div class="footer-copyright-bar">
            <div class="site-container">
                <p>Copyright &copy; <?= date('Y') ?> <a href="<?= $base_path ?>index.php"><?= e($footer_site_name) ?></a>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Back to top button -->
    <div id="scroll-to-top" class="vamtam-scroll-to-top icon" aria-label="Scroll to top" role="button" tabindex="0">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
            <path d="M15.098 8.344L.678 21.164C.081 21.694 0 22.645.5 23.279c.499.638 1.385.725 1.983.193l13.518-12.018 13.516 12.02c.6.53 1.486.445 1.985-.193s.419-1.585-.178-2.115L16.906 8.345c-.263-.234-.584-.351-.905-.351s-.641.118-.902.35z" />
        </svg>
    </div>

    <!-- Side Cart Drawer Component -->
    <?php include __DIR__ . '/components/side-cart.php'; ?>

    <!-- Mega Menu Popups (Collections 1122 & Side Menu 998) -->
    <?php include __DIR__ . '/components/popups.php'; ?>

    <!-- Essential Scripts -->
    <?php include __DIR__ . '/scripts.php'; ?>
</body>
</html>
