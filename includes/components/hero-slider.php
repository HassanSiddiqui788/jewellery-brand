<?php
/**
 * Luxury Hero Slider Component
 * Matches Olight luxury jewellery showcase
 * Featuring revslider_1.jpg, revslider_2.jpg, revslider_3.jpg
 */
$base_path = $base_path ?? './';
$is_luxury_home = (($current_page ?? '') === 'home');

if ($is_luxury_home) {
    $hero_slides = [
        [
            'image' => $base_path . 'assets/images/home-luxury/hero-western-ethnic.jpg',
            'eyebrow' => 'ATELIER JARWAYA &bull; WESTERN &amp; ETHNIC',
            'title' => 'Crafted in Silence.<span class="hl-hero-highlight">Worn with Presence.</span>',
            'desc' => 'Architectural Western chains and radiant heritage adornments brought together in warm coffee, midnight navy, and antique silver.',
            'btn_text' => 'Explore Collection &rarr;',
            'btn_link' => $base_path . 'shop/index.php',
            'sec_text' => 'The Atelier Story',
            'sec_link' => $base_path . 'pages/about.php',
            'inset_img' => $base_path . 'assets/images/home-luxury/promo-ethnic.jpg',
            'inset_kicker' => 'Featured Craft',
            'inset_title' => 'Filigree &amp; Antique Warmth',
            'inset_link' => category_url('bracelets'),
        ],
        [
            'image' => $base_path . 'assets/images/home-luxury/hero-ethnic-gold.jpg',
            'eyebrow' => 'HERITAGE EDITION &bull; BRIDAL &amp; FESTIVE',
            'title' => 'Sculpted Grace.<span class="hl-hero-highlight">Timeless Poise.</span>',
            'desc' => 'Luminous ethnic necklaces and statement silhouettes crafted for moments that deserve permanence.',
            'btn_text' => 'Explore Necklaces &rarr;',
            'btn_link' => category_url('necklaces'),
            'sec_text' => 'View Collections',
            'sec_link' => $base_path . 'shop/collections/index.php',
            'inset_img' => $base_path . 'assets/images/home-luxury/hero-western-silver.jpg',
            'inset_kicker' => 'Modern Line',
            'inset_title' => 'Sculptural Ear Adornments',
            'inset_link' => category_url('earrings'),
        ],
        [
            'image' => $base_path . 'assets/images/home-luxury/hero-western-silver.jpg',
            'eyebrow' => 'CONTEMPORARY WESTERN &bull; EVERYDAY LUXURY',
            'title' => 'Modern Form.<span class="hl-hero-highlight">Enduring Light.</span>',
            'desc' => 'Minimalist lines and refined silver accents tailored to move effortlessly from daylight to evening.',
            'btn_text' => 'Explore Earrings &rarr;',
            'btn_link' => category_url('earrings'),
            'sec_text' => 'Browse Bracelets',
            'sec_link' => category_url('bracelets'),
            'inset_img' => $base_path . 'assets/images/home-luxury/promo-gift.jpg',
            'inset_kicker' => 'Gifting Concierge',
            'inset_title' => 'Curated Keepsake Boxes',
            'inset_link' => $base_path . 'shop/index.php',
        ],
    ];
} else {
    $hero_slides = [
        [
            'image' => $base_path . 'assets/images/home-banner-images/revslider_1.jpg',
            'eyebrow' => 'JARWAYA JEWELS &bull; FINE HEIRLOOMS',
            'title' => 'The Art of<br>Pure Distinction',
            'desc' => 'Discover handcrafted necklaces, bracelets, and earrings shaped with sculptural elegance and enduring allure.',
            'btn_text' => 'Shop Collections',
            'btn_link' => $base_path . 'shop/collections/index.php',
        ],
        [
            'image' => $base_path . 'assets/images/home-banner-images/revslider_2.jpg',
            'eyebrow' => 'SCULPTURAL GRACE',
            'title' => 'Modern Forms<br>& Radiant Poise',
            'desc' => 'Each signature piece embodies balanced geometry, organic warmth, and meticulous artisanal finishing.',
            'btn_text' => 'Explore Necklaces',
            'btn_link' => $base_path . 'shop/categories/necklaces/index.php',
        ],
        [
            'image' => $base_path . 'assets/images/home-banner-images/revslider_3.jpg',
            'eyebrow' => 'CURATED ARTISTRY',
            'title' => 'Luminous Drops<br>& Contoured Cuffs',
            'desc' => 'Crafted for discerning collectors who cherish understated luxury and contemporary elegance.',
            'btn_text' => 'Discover Gallery',
            'btn_link' => $base_path . 'shop/index.php',
        ],
    ];
}
?>

<section class="luxury-hero-section" aria-label="Hero Showcase">
    <div class="swiper luxury-hero-slider">
        <div class="swiper-wrapper">
            <?php foreach ($hero_slides as $index => $slide): ?>
                <div class="swiper-slide luxury-hero-slide" style="background-image: url('<?= htmlspecialchars($slide['image'], ENT_QUOTES, 'UTF-8') ?>');">
                    <div class="luxury-hero-overlay"></div>
                    <div class="luxury-hero-container">
                        <div class="luxury-hero-caption">
                            <span class="luxury-hero-eyebrow"><?= $slide['eyebrow'] ?></span>
                            <?php if ($index === 0): ?>
                                <h1 class="luxury-hero-title"><?= $slide['title'] ?></h1>
                            <?php else: ?>
                                <h2 class="luxury-hero-title"><?= $slide['title'] ?></h2>
                            <?php endif; ?>
                            <?php if ($is_luxury_home): ?>
                                <div class="hl-hero-divider" aria-hidden="true">
                                    <span class="hl-hero-diamond">&#9670;</span>
                                </div>
                            <?php endif; ?>
                            <p class="luxury-hero-desc"><?= htmlspecialchars($slide['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="luxury-hero-actions">
                                <?php if ($is_luxury_home): ?>
                                    <a href="<?= htmlspecialchars($slide['btn_link'], ENT_QUOTES, 'UTF-8') ?>" class="hl-btn-champagne">
                                        <span><?= $slide['btn_text'] ?></span>
                                    </a>
                                    <?php if (!empty($slide['sec_text']) && !empty($slide['sec_link'])): ?>
                                        <a href="<?= htmlspecialchars($slide['sec_link'], ENT_QUOTES, 'UTF-8') ?>" class="hl-btn-outline">
                                            <span><?= htmlspecialchars($slide['sec_text'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <a href="<?= htmlspecialchars($slide['btn_link'], ENT_QUOTES, 'UTF-8') ?>" class="luxury-hero-btn">
                                        <span><?= htmlspecialchars($slide['btn_text'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ($is_luxury_home && !empty($slide['inset_img'])): ?>
                            <a href="<?= htmlspecialchars($slide['inset_link'], ENT_QUOTES, 'UTF-8') ?>" class="hl-hero-atelier-card" style="text-decoration: none;" aria-label="<?= strip_tags($slide['inset_title']) ?>">
                                <div class="hl-hero-atelier-thumb">
                                    <img src="<?= htmlspecialchars($slide['inset_img'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= strip_tags($slide['inset_title']) ?>" width="220" height="165">
                                </div>
                                <p class="hl-hero-atelier-label"><?= $slide['inset_kicker'] ?></p>
                                <p class="hl-hero-atelier-title"><?= $slide['inset_title'] ?> &rarr;</p>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Navigation Controls -->
        <button class="swiper-button-prev luxury-hero-nav" aria-label="Previous Slide"></button>
        <button class="swiper-button-next luxury-hero-nav" aria-label="Next Slide"></button>

        <!-- Pagination Bullets -->
        <div class="swiper-pagination luxury-hero-pagination"></div>

        <!-- Scroll Indicator to #position1 -->
        <a href="#position1" class="luxury-hero-scroll" aria-label="Scroll to collection">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
        </a>
    </div>
</section>

<?php if ($is_luxury_home): ?>
<section class="hl-trust-strip" aria-label="Store Assurances">
    <div class="hl-trust-grid">
        <div class="hl-trust-item" data-aos="fade-up" data-aos-delay="0">
            <div class="hl-trust-icon" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="6 3 18 3 22 9 12 21 2 9"></polygon>
                    <line x1="2" y1="9" x2="22" y2="9"></line>
                    <polyline points="6 3 9.5 9 12 21 14.5 9 18 3"></polyline>
                </svg>
            </div>
            <div>
                <h3 class="hl-trust-title">Premium Quality</h3>
                <p class="hl-trust-sub">Crafted to Perfection</p>
            </div>
        </div>
        <div class="hl-trust-item" data-aos="fade-up" data-aos-delay="60">
            <div class="hl-trust-icon" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="15" height="12" rx="1"></rect>
                    <polygon points="16 8 20 8 23 11 23 16 16 16"></polygon>
                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                </svg>
            </div>
            <div>
                <h3 class="hl-trust-title">Fast Delivery</h3>
                <p class="hl-trust-sub">Across Pakistan</p>
            </div>
        </div>
        <div class="hl-trust-item" data-aos="fade-up" data-aos-delay="120">
            <div class="hl-trust-icon" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2l8 4v6c0 5.25-3.4 9.74-8 11-4.6-1.26-8-5.75-8-11V6l8-4z"></path>
                    <polyline points="9 12 11 14 15 10"></polyline>
                </svg>
            </div>
            <div>
                <h3 class="hl-trust-title">Secure Payments</h3>
                <p class="hl-trust-sub">Shop with Confidence</p>
            </div>
        </div>
        <div class="hl-trust-item" data-aos="fade-up" data-aos-delay="180">
            <div class="hl-trust-icon" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                    <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                </svg>
            </div>
            <div>
                <h3 class="hl-trust-title">Dedicated Support</h3>
                <p class="hl-trust-sub">Always Here for You</p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
