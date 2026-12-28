<?php
/**
 * Page: About Us – JARWAYA JEWELS
 * Editorial Brand Story, Philosophy, Collections & Atelier Commitment
 */
require_once __DIR__ . '/../includes/config.php';
$base_path = '../';
$page_title = 'About Us – JARWAYA JEWELS';
$current_page = 'about';
$body_class = 'page page-about page-home-luxury page-about-luxury';

// Reuse exact homepage header/footer styles + load About page specific styling
$page_css = ['home-luxury.css?v=6', 'about-luxury.css?v=2'];
$page_scripts = ['home-luxury.js?v=1'];

require_once __DIR__ . '/../includes/header.php';

// Dynamic database category preview items (no hardcoded product substitutes)
$ethnicPreviewList = get_catalog_products('earrings', 1, null, true);
$westernPreviewList = get_catalog_products('bracelets', 1, null, true);
$ethnicPreview = $ethnicPreviewList[0] ?? null;
$westernPreview = $westernPreviewList[0] ?? null;
$ethnicPreviewImg = $ethnicPreview ? get_product_main_image($ethnicPreview) : 'assets/images/home-luxury/promo-ethnic.jpg';
$westernPreviewImg = $westernPreview ? get_product_main_image($westernPreview) : 'assets/images/home-luxury/promo-western.jpg';
?>

<main id="main-content" class="site-main">

    <!-- A. About Hero Section -->
    <section class="al-hero" aria-label="About JARWAYA JEWELS">
        <div class="al-hero-bg" style="background-image: url('<?= $base_path ?>assets/images/home-luxury/hero-ethnic-gold.jpg');" aria-hidden="true"></div>
        <div class="al-hero-scrim" aria-hidden="true"></div>

        <div class="hl-container">
            <div class="al-hero-grid">
                <div class="hl-reveal">
                    <span class="al-eyebrow">The House of Jarwaya</span>
                    <h1 class="al-hero-title">
                        The Art of
                        <em>Timeless Elegance.</em>
                    </h1>
                    <p class="al-hero-lead">
                        Born from a quiet reverence for proportion, light, and enduring silhouette, JARWAYA JEWELS unites refined Western minimalism with expressive heritage adornment.
                    </p>
                    <div class="al-hero-actions">
                        <a href="<?= $base_path ?>shop/collections/index.php" class="hl-btn-champagne">Explore Collections &rarr;</a>
                        <a href="#our-story" class="hl-btn-outline">Read Our Story</a>
                    </div>
                </div>

                <div class="al-hero-frame hl-reveal">
                    <img src="<?= $base_path ?>assets/images/2020/10/05-1.jpg"
                         alt="JARWAYA JEWELS Statement Collar Necklace Portrait"
                         width="858" height="1371">
                </div>
            </div>
        </div>
    </section>

    <!-- B. Our Story (Warm Coffee Background + Antique Silver Details) -->
    <section id="our-story" class="al-story" aria-label="Our Story">
        <div class="hl-container">
            <div class="al-story-grid">
                <div class="al-story-media hl-reveal">
                    <div class="al-story-portrait">
                        <img src="<?= $base_path ?>assets/images/home-luxury/promo-ethnic.jpg"
                             alt="Heritage Filigree Detailing on Roasted Coffee Silk"
                             width="960" height="540" loading="lazy">
                    </div>
                    <div class="al-story-inset">
                        <img src="<?= $base_path ?>assets/images/2020/05/iStock-1136336605.jpg"
                             alt="Contemporary Star Earring Silhouette"
                             width="1070" height="1552" loading="lazy">
                    </div>
                </div>

                <div class="al-story-copy hl-reveal">
                    <span class="al-eyebrow">01 / Our Story</span>
                    <h2 class="al-silver-heading">Where Heritage Ornament Meets Modern Poise</h2>
                    <div class="al-silver-rule" aria-hidden="true"></div>
                    <p>
                        JARWAYA JEWELS was envisioned around a straightforward conviction: fine jewellery should feel deliberate from the moment you first lift it from the box to every evening you wear it.
                    </p>
                    <p>
                        Drawing from both celebratory South Asian traditions and sculptural contemporary forms, every necklace, bracelet, and pair of earrings in our curated gallery is selected for balance, tactile finish, and effortless wearability across seasons.
                    </p>
                    <blockquote class="al-story-quote">
                        &ldquo;We craft for individuals who value subtle grandeur over fleeting spectacle—silhouettes shaped to carry memory gracefully.&rdquo;
                    </blockquote>
                </div>
            </div>
        </div>
    </section>

    <!-- C. Our Philosophy (Warm Ivory Editorial Strip) -->
    <section class="al-philosophy" aria-label="Our Philosophy">
        <div class="hl-container">
            <div class="al-philosophy-layout">
                <div class="hl-reveal">
                    <span class="al-kicker-navy">02 / Our Philosophy</span>
                    <h2 class="al-heading-ink">Guided by Balance, Silhouette &amp; Restraint</h2>

                    <div class="al-pillar-list">
                        <div class="al-pillar-item">
                            <span class="al-pillar-num">I.</span>
                            <div>
                                <h3 class="al-pillar-title">Harmonious Proportion</h3>
                                <p class="al-pillar-desc">Each curve, clasp, and drop is proportioned to drape naturally along the neckline, wrist, and ear—balancing presence with everyday comfort.</p>
                            </div>
                        </div>

                        <div class="al-pillar-item">
                            <span class="al-pillar-num">II.</span>
                            <div>
                                <h3 class="al-pillar-title">Intentional Styling</h3>
                                <p class="al-pillar-desc">Rather than chasing passing novelty, we curate enduring forms designed to move confidently from intimate gatherings to festive occasions.</p>
                            </div>
                        </div>

                        <div class="al-pillar-item">
                            <span class="al-pillar-num">III.</span>
                            <div>
                                <h3 class="al-pillar-title">Personal Expression</h3>
                                <p class="al-pillar-desc">Jewellery completes the moment quietly—whether layered in delicate modern chains or worn as a singular traditional statement.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="al-philosophy-frame hl-reveal">
                    <img src="<?= $base_path ?>assets/images/2020/09/iStock-1153651470-Rings.jpg"
                         alt="Sculptural Ring & Gold Proportions Study"
                         width="848" height="1250" loading="lazy">
                    <div class="al-philosophy-caption">
                        &ldquo;Quiet details—measured edges, luminous polish, and honest proportion.&rdquo;
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- D. Our Collections — Western & Heritage Showcase (Deep Midnight Navy) -->
    <section class="al-collections" aria-label="Western and Ethnic Collections">
        <div class="hl-container">
            <div class="al-collections-head hl-reveal">
                <div>
                    <span class="al-eyebrow">03 / Our Collections</span>
                    <h2 class="al-silver-heading" style="margin-bottom: 0 !important;">Western Minimalism &amp; Heritage Adornment</h2>
                </div>
                <p>Explore both chapters of the Jarwaya repertoire—connected directly to our live gallery across Pakistan.</p>
            </div>

            <div class="al-collections-duet">
                <!-- Ethnic Collection Editorial Panel -->
                <article class="al-duet-panel hl-reveal">
                    <div class="al-duet-media">
                        <img src="<?= $base_path ?>assets/images/home-luxury/hero-western-ethnic.jpg"
                             alt="Ethnic Statement &amp; Heritage Jewellery"
                             width="1344" height="756" loading="lazy">
                    </div>
                    <div class="al-duet-body">
                        <div class="al-duet-copy">
                            <h3>Ethnic Heritage</h3>
                            <p>Ornate drops, crystal collars, and celebratory motifs crafted to honour timeless traditions with luminous depth.</p>
                            <a href="<?= e(category_url('earrings')) ?>" class="hl-inline-link">Browse Earrings &amp; Necklaces &rarr;</a>
                        </div>
                        <a href="<?= $ethnicPreview ? e(product_url($ethnicPreview->slug)) : e(category_url('earrings')) ?>" class="al-duet-preview" aria-label="Featured Ethnic Piece">
                            <img src="<?= $base_path ?><?= esc_attr($ethnicPreviewImg) ?>" alt="<?= $ethnicPreview ? esc_attr($ethnicPreview->name) : 'Ethnic Earrings' ?>" loading="lazy">
                        </a>
                    </div>
                </article>

                <!-- Western Collection Editorial Panel -->
                <article class="al-duet-panel hl-reveal">
                    <div class="al-duet-media">
                        <img src="<?= $base_path ?>assets/images/home-luxury/hero-western-silver.jpg"
                             alt="Contemporary Western Studio Jewellery"
                             width="1344" height="756" loading="lazy">
                    </div>
                    <div class="al-duet-body">
                        <div class="al-duet-copy">
                            <h3>Western Contemporary</h3>
                            <p>Clean silver bracelets, sculptural geometric studs, and layered accents tailored for effortless modern styling.</p>
                            <a href="<?= e(category_url('bracelets')) ?>" class="hl-inline-link">Browse Bracelets &amp; Chains &rarr;</a>
                        </div>
                        <a href="<?= $westernPreview ? e(product_url($westernPreview->slug)) : e(category_url('bracelets')) ?>" class="al-duet-preview" aria-label="Featured Western Piece">
                            <img src="<?= $base_path ?><?= esc_attr($westernPreviewImg) ?>" alt="<?= $westernPreview ? esc_attr($westernPreview->name) : 'Western Bracelet' ?>" loading="lazy">
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- E. Our Commitment (Rich Espresso Ledger) -->
    <section class="al-commitment" aria-label="Our Commitment">
        <div class="hl-container">
            <div class="al-commitment-header hl-reveal">
                <span class="al-eyebrow" style="justify-content: center;">04 / Our Commitment</span>
                <h2 class="al-silver-heading">Crafted with Care, Delivered with Clarity</h2>
                <p>Every order is handled with attentive presentation, transparent live stock availability, and dedicated concierge assistance across Pakistan.</p>
            </div>

            <div class="al-commitment-row hl-reveal">
                <div class="al-commit-col">
                    <div class="al-commit-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="6 3 18 3 22 9 12 21 2 9"></polygon>
                            <line x1="2" y1="9" x2="22" y2="9"></line>
                            <polyline points="6 3 9.5 9 12 21 14.5 9 18 3"></polyline>
                        </svg>
                    </div>
                    <h3>Attention to Detail</h3>
                    <p>Pieces are individually inspected prior to dispatch so clasps, stone settings, and polished surfaces arrive clean and ready to wear.</p>
                </div>

                <div class="al-commit-col">
                    <div class="al-commit-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="7" width="20" height="14" rx="2"></rect>
                            <path d="M16 7V5a4 4 0 0 0-8 0v2"></path>
                        </svg>
                    </div>
                    <h3>Refined Client Experience</h3>
                    <p>From straightforward guest or member checkout in PKR to Cash on Delivery convenience, every step respects your time and clarity.</p>
                </div>

                <div class="al-commit-col">
                    <div class="al-commit-icon" aria-hidden="true">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </div>
                    <h3>Direct Advisory</h3>
                    <p>Have questions on sizing, gifting, or order status? Our concierge team is directly reachable for personal styling and delivery support.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- F. Closing Brand Invitation -->
    <section class="al-closing" aria-label="Explore Jewellery Collections">
        <div class="hl-container">
            <div class="al-closing-banner hl-reveal" style="background-image: url('<?= $base_path ?>assets/images/home-luxury/promo-gift.jpg');">
                <div class="al-closing-content">
                    <span class="al-eyebrow">Enter the Gallery</span>
                    <h2>Find the Silhouette Spoken in Your Light</h2>
                    <p>Discover curated Necklaces, Earrings, and Bracelets ready for delivery across Pakistan—crafted for personal milestones and understated daily luxury.</p>
                    <div class="al-hero-actions">
                        <a href="<?= $base_path ?>shop/index.php" class="hl-btn-champagne">Shop All Jewellery &rarr;</a>
                        <a href="<?= $base_path ?>shop/collections/index.php" class="hl-btn-outline">View Collections</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
