<?php
/**
 * Page: Home – JARWAYA JEWELS
 * Exquisite Fine Jewellery & Modern Heirlooms
 */
require_once __DIR__ . '/includes/config.php';
$base_path = './';
$page_title = 'JARWAYA JEWELS – Exquisite Fine Jewellery & Modern Heirlooms';
$current_page = 'home';

$body_class = 'home page-home-luxury';
$page_css = ['swiper.min.css', 'hero-banner.css', 'promo-banners.css', 'home-luxury.css?v=3'];
$page_scripts = ['swiper.min.js', 'hero-banner.js'];
require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. Luxury Hero Banner Slider (Featuring revslider 1, 2, 3) -->
<?php include __DIR__ . '/includes/components/hero-slider.php'; ?>

<main id="main-content" class="site-main">
    <!-- 2. Dual Promotional Banners & Sliding Black Ribbon -->
    <?php include __DIR__ . '/includes/components/promo-dual-banner.php'; ?>

    <!-- 3. Selected Works / Featured Products Grid -->
    <?php
    $featured_products = get_featured_products(6);
    ?>
    <section id="position1" class="home-featured-section" aria-label="Featured Creations">
        <div class="hl-section-crest" data-aos="fade-up">
            <div class="hl-crest-line">
                <svg width="20" height="16" viewBox="0 0 24 20" fill="none" stroke="#D4B08C" stroke-width="1.4" aria-hidden="true">
                    <polygon points="5,2 19,2 23,7 12,18 1,7"></polygon>
                    <line x1="1" y1="7" x2="23" y2="7"></line>
                    <polyline points="5,2 9,7 12,18 15,7 19,2"></polyline>
                </svg>
            </div>
            <h2 class="hl-section-title">Featured Creations</h2>
            <p class="hl-section-subtitle">Exquisite pieces. Timeless beauty.</p>
        </div>

        <div class="home-products-grid hl-featured-grid">
            <?php if (!empty($featured_products)): ?>
                <?php foreach ($featured_products as $idx => $prod): ?>
                    <?php
                    $canPurchase = $prod->isPurchasable();
                    $btnLabel = $canPurchase ? 'Add to Cart' : ($prod->stockQty === 0 ? 'Sold Out' : 'Unavailable');
                    ?>
                    <article class="product hl-product-card" data-aos="fade-up" data-aos-delay="<?= ($idx % 6) * 60 ?>">
                        <a href="<?= e(product_url($prod->slug)) ?>" class="hl-product-card-link">
                            <div class="hl-product-thumb">
                                <img src="<?= $base_path ?><?= esc_attr(get_product_main_image($prod)) ?>"
                                     alt="<?= esc_attr($prod->name) ?>"
                                     class="attachment-woocommerce_thumbnail"
                                     width="420" height="440" loading="lazy">
                            </div>
                            <div class="hl-product-body">
                                <h3 class="hl-product-title woocommerce-loop-product__title"><?= e($prod->name) ?></h3>
                                <div class="hl-product-price price">
                                    <span class="woocommerce-Price-amount"><?= format_price($prod->effectivePrice()) ?></span>
                                </div>
                                <?= render_stock_badge_html($prod, true) ?>
                                <?= render_product_stars_html($prod->ratingAvg, $prod->reviewCount) ?>
                            </div>
                        </a>
                        <button type="button"
                                class="hl-card-cart-btn add_to_cart_button"
                                value="<?= (int)$prod->id ?>"
                                data-product-slug="<?= esc_attr($prod->slug) ?>"
                                data-product-url="<?= esc_attr(product_url($prod->slug)) ?>"
                                data-max-stock="<?= (int)$prod->stockQty ?>"
                                data-can-purchase="<?= $canPurchase ? '1' : '0' ?>"
                                <?= !$canPurchase ? 'disabled' : '' ?>>
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                            <span><?= e($btnLabel) ?></span>
                        </button>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1 / -1; text-align: center; padding: 36px 20px; color: #8E9EB3; font-size: 14px;">No active featured creations are available in the catalog yet.</p>
            <?php endif; ?>
        </div>

        <div class="hl-view-all-wrap" data-aos="fade-up">
            <a href="<?= $base_path ?>shop/index.php" class="hl-btn-outline">View All Products &rarr;</a>
        </div>
    </section>

    <!-- 4. Editorial Split 1: Sculptural Grace -->
    <section class="home-editorial-split" aria-label="Featured Collection">
        <div class="editorial-row">
            <div class="editorial-image-wrap">
                <img src="<?= $base_path ?>assets/images/2020/05/iStock-1136336605.jpg" 
                     alt="JARWAYA JEWELS Editorial" 
                     width="1070" height="1552" loading="lazy">
            </div>
            <div class="editorial-content">
                <h2 class="editorial-title">Sculptural Grace<br>& Timeless Allure</h2>
                <p class="editorial-subtitle">Every piece is thoughtfully contoured with harmonious proportions and hand-finished brilliance.</p>
                <a href="<?= $base_path ?>shop/categories/necklaces/index.php" class="editorial-btn">
                    discover necklaces
                </a>
            </div>
        </div>

        <!-- 5. Editorial Split 2: Artisanal Mastery -->
        <div class="editorial-row reverse">
            <div class="editorial-image-wrap">
                <img src="<?= $base_path ?>assets/images/2020/05/iStock-1136336598.jpg" 
                     alt="Artisanal Mastery" 
                     width="1070" height="1552" loading="lazy">
            </div>
            <div class="editorial-content">
                <h2 class="editorial-title">Artisanal Mastery<br>& Modern Heirlooms</h2>
                <p class="editorial-subtitle">Crafted for discerning collectors who cherish understated opulence and enduring character.</p>
                <a href="<?= $base_path ?>shop/collections/index.php" class="editorial-btn">
                    explore collections
                </a>
            </div>
        </div>
    </section>

    <!-- 6. Collections Showcase Intro & Categories (Necklaces, Bracelets, Earrings) -->
    <section class="home-categories-section" aria-label="Product Categories">
        <div class="collections-watermark-wrap">
            <span class="collections-back-text" aria-hidden="true">collections</span>
            <div class="collections-hand-wrap">
                <img src="<?= $base_path ?>assets/images/2020/11/iStock-1164770941-Hand.png" 
                     alt="Artisan Jewelry Handcraft" 
                     class="home-hand-showcase" width="169" height="524" loading="lazy">
            </div>
        </div>
        <p class="home-quote-text">
            &ldquo;Jewellery that speaks with subtle grandeur&mdash;crafted with passion, shaped by heritage, and destined to be cherished forever.&rdquo;
        </p>

        <?php
        $home_categories = get_catalog_categories();
        ?>
        <div class="categories-slider-wrap" data-aos="fade-up">
            <div class="swiper categories-swiper" aria-label="Category Showcase Slider">
                <div class="swiper-wrapper categories-grid">
                    <?php foreach ($home_categories as $cat): ?>
                        <?php
                        $catTitle = (string) ($cat->name ?? 'Jewellery');
                        $catSlug = (string) ($cat->slug ?? 'collections');
                        $catLetter = strtoupper(mb_substr(trim($catTitle), 0, 1, 'UTF-8'));
                        $catImg = !empty($cat->image) ? ltrim((string) $cat->image, '/') : 'assets/icons/logo.png?v=4';
                        ?>
                        <div class="swiper-slide category-slide">
                            <a href="<?= e(category_url($catSlug)) ?>" class="category-card" aria-label="<?= esc_attr($catTitle) ?> Collection">
                                <div class="category-card-thumb">
                                    <img src="<?= $base_path ?><?= esc_attr($catImg) ?>" 
                                         alt="<?= esc_attr($catTitle) ?> Collection" 
                                         width="420" height="641" loading="lazy">
                                </div>
                                <div class="category-card-overlay" aria-hidden="true"></div>
                                <div class="category-card-body">
                                    <span class="category-card-letter" aria-hidden="true"><?= e($catLetter) ?></span>
                                    <h3 class="category-card-title"><?= e($catTitle) ?></h3>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="categories-swiper-pagination swiper-pagination"></div>
            </div>

            <button type="button" class="categories-nav-btn categories-nav-prev" aria-label="Previous categories">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
            <button type="button" class="categories-nav-btn categories-nav-next" aria-label="Next categories">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>
        </div>

        <div style="margin-top: 20px;">
            <a href="<?= $base_path ?>shop/collections/index.php" class="editorial-btn">
                explore collections
            </a>
        </div>
    </section>

    <!-- 7. Customer Testimonials -->
    <section class="home-testimonials-section" aria-label="Customer Testimonials">
        <div class="home-testimonials-container">
            <div class="home-testimonials-header">
                <h2 class="home-testimonials-title">What Our Clients Say</h2>
                <p class="home-testimonials-subtitle">Adorn Yourself in Glamour: Discover Real Collector Experiences</p>
            </div>

            <div class="home-testimonials-grid">
                <!-- Testimonial 1 -->
                <article class="home-testimonial-card">
                    <div class="testimonial-stars" aria-label="5 out of 5 stars">
                        &#9733;&#9733;&#9733;&#9733;&#9733;
                    </div>
                    <h3 class="testimonial-quote-title">&ldquo; Sculptural Masterpiece &rdquo;</h3>
                    <p class="testimonial-text">
                        The craftsmanship of the Splash Golden Necklace is breathtaking. The radiant finish and substantial weight feel truly luxurious and timeless.
                    </p>
                    <div class="testimonial-author">
                        <img src="<?= $base_path ?>assets/images/testimonials/avatar-1.jpg" alt="Sophia Rahman" class="testimonial-avatar" width="36" height="36" loading="lazy">
                        <div class="testimonial-author-meta">
                            <strong class="testimonial-author-name">Sophia Rahman</strong>
                            <span class="testimonial-author-role">Lahore, Pakistan</span>
                        </div>
                    </div>
                </article>

                <!-- Testimonial 2 -->
                <article class="home-testimonial-card">
                    <div class="testimonial-stars" aria-label="5 out of 5 stars">
                        &#9733;&#9733;&#9733;&#9733;&#9733;
                    </div>
                    <h3 class="testimonial-quote-title">&ldquo; Understated Opulence &rdquo;</h3>
                    <p class="testimonial-text">
                        My Miro Golden Bracelet has become an everyday staple. Subtle, elegant, and turns heads at every dinner and gathering I attend.
                    </p>
                    <div class="testimonial-author">
                        <img src="<?= $base_path ?>assets/images/testimonials/avatar-2.jpg" alt="Ayesha Tariq" class="testimonial-avatar" width="36" height="36" loading="lazy">
                        <div class="testimonial-author-meta">
                            <strong class="testimonial-author-name">Ayesha Tariq</strong>
                            <span class="testimonial-author-role">Karachi, Pakistan</span>
                        </div>
                    </div>
                </article>

                <!-- Testimonial 3 -->
                <article class="home-testimonial-card">
                    <div class="testimonial-stars" aria-label="5 out of 5 stars">
                        &#9733;&#9733;&#9733;&#9733;&#9733;
                    </div>
                    <h3 class="testimonial-quote-title">&ldquo; Flawless Quality &rdquo;</h3>
                    <p class="testimonial-text">
                        Exceptional craftsmanship and swift insured delivery to Islamabad. The Curves Golden Earrings catch the light with unmatched radiance.
                    </p>
                    <div class="testimonial-author">
                        <img src="<?= $base_path ?>assets/images/testimonials/avatar-3.jpg" alt="Mahnoor Khan" class="testimonial-avatar" width="36" height="36" loading="lazy">
                        <div class="testimonial-author-meta">
                            <strong class="testimonial-author-name">Mahnoor Khan</strong>
                            <span class="testimonial-author-role">Islamabad, Pakistan</span>
                        </div>
                    </div>
                </article>

                <!-- Testimonial 4 -->
                <article class="home-testimonial-card">
                    <div class="testimonial-stars" aria-label="5 out of 5 stars">
                        &#9733;&#9733;&#9733;&#9733;&#9733;
                    </div>
                    <h3 class="testimonial-quote-title">&ldquo; Pure Luxury Distinction &rdquo;</h3>
                    <p class="testimonial-text">
                        JARWAYA JEWELS sets a new standard for luxury fine jewellery in Pakistan. Exquisite velvet packaging and true heirloom artistry.
                    </p>
                    <div class="testimonial-author">
                        <img src="<?= $base_path ?>assets/images/testimonials/avatar-4.jpg" alt="Zainab Malik" class="testimonial-avatar" width="36" height="36" loading="lazy">
                        <div class="testimonial-author-meta">
                            <strong class="testimonial-author-name">Zainab Malik</strong>
                            <span class="testimonial-author-role">Lahore, Pakistan</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- 8. Shop The Latest Trends Full-Width Banner -->
    <section class="home-trends-banner-section" style="background-image: url('<?= $base_path ?>assets/images/2024/h1_bn-6.jpg');" aria-label="Shop The Latest Trends">
        <div class="home-trends-banner-container">
            <div class="home-trends-banner-content">
                <span class="home-trends-eyebrow">JARWAYA COLLECTION</span>
                <h2 class="home-trends-title">Shop The Latest Trends</h2>
                <p class="home-trends-desc">
                    Exceptional Handcrafted Design to Enhance<br>the Magnificent Glow
                </p>
                <div class="home-trends-action">
                    <a href="<?= $base_path ?>shop/index.php" class="home-trends-btn">Shop Now</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
