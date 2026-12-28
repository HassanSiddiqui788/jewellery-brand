<?php
/**
 * Global Universal Footer Component
 * Single Source of Truth for Lorem Ipsum Store
 */
$base_path = $base_path ?? './';
?>
        </div><!-- /#main-content -->
    </div><!-- /#page -->

    <!-- =====================================================================
         Universal Luxury Footer Component
         ===================================================================== -->
    <footer id="main-footer" class="main-footer site-footer">
        <div class="site-container">
            <!-- Brand Logo -->
            <div class="footer-logo-wrap">
                <a href="<?= $base_path ?>index.php" aria-label="Home">
                    <?php if (strpos($_SERVER['PHP_SELF'] ?? '', '/admin/') === false): ?>
                        <img width="110" height="103" src="<?= $base_path ?>assets/icons/logo-luxury.png?v=3" alt="JARWAYA JEWELS" class="footer-logo-img">
                    <?php else: ?>
                        <img width="110" height="103" src="<?= $base_path ?>assets/icons/logo.png?v=5" alt="JARWAYA JEWELS" class="footer-logo-img">
                    <?php endif; ?>
                </a>
            </div>

            <!-- Balanced Navigation Columns -->
            <div class="footer-columns-container<?= (strpos($_SERVER['PHP_SELF'] ?? '', '/admin/') === false) ? ' hl-footer-grid-4' : '' ?>">
                <!-- Column 1: About -->
                <div class="footer-col">
                    <h5 class="footer-col-title">About</h5>
                    <ul class="footer-nav-list">
                        <li><a href="<?= $base_path ?>pages/about.php">Our Atelier Story</a></li>
                        <li><a href="<?= $base_path ?>blog/index.php">Editorial Journal</a></li>
                        <li><a href="<?= $base_path ?>pages/contact.php">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Column 2: Store -->
                <div class="footer-col">
                    <h5 class="footer-col-title">Collections</h5>
                    <ul class="footer-nav-list">
                        <li><a href="<?= $base_path ?>shop/collections/index.php">All Collections</a></li>
                        <li><a href="<?= $base_path ?>shop/categories/necklaces/index.php">Necklaces</a></li>
                        <li><a href="<?= $base_path ?>shop/categories/bracelets/index.php">Bracelets</a></li>
                        <li><a href="<?= $base_path ?>shop/categories/earrings/index.php">Earrings</a></li>
                    </ul>
                </div>

                <!-- Column 3: Care -->
                <div class="footer-col">
                    <h5 class="footer-col-title">Client Care</h5>
                    <ul class="footer-nav-list">
                        <li><a href="<?= $base_path ?>pages/shipping.php">Insured Delivery</a></li>
                        <li><a href="<?= $base_path ?>pages/returns.php">Returns &amp; Exchanges</a></li>
                        <li><a href="<?= $base_path ?>pages/faq.php">FAQ</a></li>
                        <li><a href="<?= $base_path ?>pages/privacy-policy.php">Privacy Policy</a></li>
                    </ul>
                </div>

                <?php if (strpos($_SERVER['PHP_SELF'] ?? '', '/admin/') === false): ?>
                <!-- Column 4: Concierge Contact (Verified Existing Info) -->
                <div class="footer-col">
                    <h5 class="footer-col-title">Concierge</h5>
                    <p class="hl-footer-contact-line"><a href="tel:+923001234567">+92 (300) 123-4567</a></p>
                    <p class="hl-footer-contact-line"><a href="mailto:concierge@jarwayajewels.com">concierge@jarwayajewels.com</a></p>
                    <p class="hl-footer-contact-line">Mon&ndash;Fri: 10:00 AM &ndash; 7:00 PM<br>Saturday: 11:00 AM &ndash; 5:00 PM (PKT)</p>
                </div>
                <?php endif; ?>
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
                <a href="" target="_blank" rel="noopener" aria-label="Instagram" class="footer-social-link">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="" target="_blank" rel="noopener" aria-label="Facebook" class="footer-social-link">
                    <i class="fab fa-facebook"></i>
                </a>
                <a href="" target="_blank" rel="noopener" aria-label="Etsy" class="footer-social-link">
                    <i class="fab fa-etsy"></i>
                </a>
            </div>
        </div>

        <div class="footer-marquee-bottom">
            <div class="footer-marquee-track footer-marquee-track-reverse">
                <span class="footer-marquee-text">Curated Collections &bull; Pure Distinction &bull; Radiant Heirlooms &bull;&nbsp;</span>
                <span class="footer-marquee-text" aria-hidden="true">Curated Collections &bull; Pure Distinction &bull; Radiant Heirlooms &bull;&nbsp;</span>
            </div>
        </div>

        <!-- Copyright Bottom Bar -->
        <div class="footer-copyright-bar">
            <div class="site-container">
                <p>Copyright &copy; <?= date('Y') ?> <a href="<?= $base_path ?>index.php">JARWAYA JEWELS</a>. All rights reserved.</p>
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
