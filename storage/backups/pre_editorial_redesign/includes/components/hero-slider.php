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
            'eyebrow' => 'JARWAYA JEWELS &bull; FINE HEIRLOOMS',
            'title' => 'Timeless Elegance.<span class="hl-hero-highlight">Modern Expression.</span>',
            'desc' => 'Discover jewellery that defines your individuality.',
            'btn_text' => 'Explore Collection &rarr;',
            'btn_link' => $base_path . 'shop/index.php',
            'sec_text' => 'Discover Our Story',
            'sec_link' => $base_path . 'pages/about.php',
        ],
        [
            'image' => $base_path . 'assets/images/home-luxury/hero-ethnic-gold.jpg',
            'eyebrow' => 'ETHNIC &bull; ARTISAN HERITAGE',
            'title' => 'Traditional Grace.<span class="hl-hero-highlight">Radiant Poise.</span>',
            'desc' => 'Exquisite bridal and heritage designs sculpted in warm champagne and zircon tones.',
            'btn_text' => 'Shop Necklaces &rarr;',
            'btn_link' => $base_path . 'shop/categories/necklaces/index.php',
            'sec_text' => 'View Collections',
            'sec_link' => $base_path . 'shop/collections/index.php',
        ],
        [
            'image' => $base_path . 'assets/images/home-luxury/hero-western-silver.jpg',
            'eyebrow' => 'WESTERN &bull; CONTEMPORARY LUXURY',
            'title' => 'Luminous Forms.<span class="hl-hero-highlight">Effortless Allure.</span>',
            'desc' => 'Antique silver and deep navy accents tailored for every refined occasion.',
            'btn_text' => 'Shop Earrings &rarr;',
            'btn_link' => $base_path . 'shop/categories/earrings/index.php',
            'sec_text' => 'Browse Bracelets',
            'sec_link' => $base_path . 'shop/categories/bracelets/index.php',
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
