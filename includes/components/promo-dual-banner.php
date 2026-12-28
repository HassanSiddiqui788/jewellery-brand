<?php
/**
 * Dual Promotional Banners with Sliding Black Ribbon Component
 * Features assets/images/2024/h1_bn-1.jpg and assets/images/2024/h1_bn-2.jpg
 */
$base_path = $base_path ?? './';
if (($current_page ?? '') === 'home'):
?>
<section class="promo-dual-banners-section" aria-label="Curated Showcase Mosaic">
    <div class="hl-mosaic-grid">
        <!-- Left: Tall Arched Gift Atelier Showcase -->
        <article class="hl-mosaic-arch hl-reveal"
                 style="background-image: url('<?= htmlspecialchars($base_path . 'assets/images/home-luxury/promo-gift.jpg', ENT_QUOTES, 'UTF-8') ?>');">
            <div class="hl-mosaic-arch-body">
                <span class="hl-mosaic-eyebrow">Concierge Gifting</span>
                <h2 class="hl-mosaic-title">A Keepsake Wrapped in Distinction</h2>
                <p class="hl-mosaic-desc">Presented in dark velvet boxes with satin coffee ribbon—ready for milestones, celebrations, and timeless gestures.</p>
                <a href="<?= htmlspecialchars($base_path . 'shop/index.php', ENT_QUOTES, 'UTF-8') ?>" class="hl-btn-champagne">Shop Gift Collection &rarr;</a>
            </div>
        </article>

        <!-- Right: Staggered Editorial Splits -->
        <div class="hl-mosaic-stack">
            <article class="hl-mosaic-row-card hl-reveal">
                <div class="hl-mosaic-row-content">
                    <span class="hl-mosaic-eyebrow">Necklace Vault</span>
                    <h2 class="hl-mosaic-title">Sculpted Necklines</h2>
                    <p class="hl-mosaic-desc">Layered chains, statement pendants, and refined silhouettes crafted for quiet luminosity.</p>
                    <a href="<?= htmlspecialchars(category_url('necklaces'), ENT_QUOTES, 'UTF-8') ?>" class="hl-inline-link">Explore Necklaces &rarr;</a>
                </div>
                <div class="hl-mosaic-row-media">
                    <img src="<?= htmlspecialchars($base_path . 'assets/images/home-luxury/hero-ethnic-gold.jpg', ENT_QUOTES, 'UTF-8') ?>" alt="Sculpted Necklines Collection" loading="lazy">
                </div>
            </article>

            <article class="hl-mosaic-row-card is-silver hl-reveal">
                <div class="hl-mosaic-row-content">
                    <span class="hl-mosaic-eyebrow">Western Luminance</span>
                    <h2 class="hl-mosaic-title">Poised at Every Angle</h2>
                    <p class="hl-mosaic-desc">From crisp silver silhouettes and minimalist cuffs to luminous crystals that catch every glint of evening light.</p>
                    <a href="<?= htmlspecialchars(category_url('earrings'), ENT_QUOTES, 'UTF-8') ?>" class="hl-inline-link">Explore Earrings &rarr;</a>
                </div>
                <div class="hl-mosaic-row-media">
                    <img src="<?= htmlspecialchars($base_path . 'assets/images/home-luxury/promo-western.jpg', ENT_QUOTES, 'UTF-8') ?>" alt="Western Luminance Jewellery Collection" loading="lazy">
                </div>
            </article>
        </div>
    </div>
</section>
<?php else: ?>

<section class="promo-dual-banners-section" aria-label="Featured Promotions">
    <div class="promo-banners-container">
        <!-- Banner 1: Our Earrings -->
        <article class="promo-banner-card promo-banner-left" style="background-image: url('<?= htmlspecialchars($base_path . 'assets/images/2024/h1_bn-1.jpg', ENT_QUOTES, 'UTF-8') ?>');">
            <div class="promo-banner-content">
                <span class="promo-banner-eyebrow">OUR EARRINGS</span>
                <h2 class="promo-banner-title">Add These<br>To Your Style<br>Roster.</h2>
                <p class="promo-banner-desc">Grab the deal right now! you can get<br class="promo-br-desktop"> extra 15% off this season.</p>
                <div class="promo-banner-action">
                    <a href="<?= htmlspecialchars($base_path . 'shop/categories/earrings/index.php', ENT_QUOTES, 'UTF-8') ?>" class="promo-banner-btn">Shop Now</a>
                </div>
            </div>
        </article>

        <!-- Banner 2: Favorite Items / Unique Engagement Rings -->
        <article class="promo-banner-card promo-banner-right" style="background-image: url('<?= htmlspecialchars($base_path . 'assets/images/2024/h1_bn-2.jpg', ENT_QUOTES, 'UTF-8') ?>');">
            <div class="promo-banner-content">
                <span class="promo-banner-eyebrow">FAVORITE ITEMS</span>
                <h2 class="promo-banner-title">Unique<br>Engagement<br>Rings</h2>
                <p class="promo-banner-desc">From special antique diamonds to<br class="promo-br-desktop"> one-of-a-kind colored gemstones</p>
                <div class="promo-banner-action">
                    <a href="<?= htmlspecialchars($base_path . 'shop/collections/index.php', ENT_QUOTES, 'UTF-8') ?>" class="promo-banner-btn">Shop Now</a>
                </div>
            </div>
        </article>
    </div>

    <!-- Sliding Black Ribbon Marquee -->
    <div class="promo-ribbon-slider" aria-label="Brand Highlights" role="region">
        <div class="promo-ribbon-track">
            <!-- First Group -->
            <div class="promo-ribbon-group">
                <span class="ribbon-item">Elegant And Everlasting</span>
                <span class="ribbon-star" aria-hidden="true">
                    <svg class="ribbon-star-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.5C12.55 4.5 13 4.05 13 3.5V1.5C13 0.95 12.55 0.5 12 0.5C11.45 0.5 11 0.95 11 1.5V3.5C11 4.05 11.45 4.5 12 4.5ZM17.3 6.7C17.69 6.31 18.32 6.31 18.71 6.7C19.1 7.09 19.1 7.72 18.71 8.11L17.3 9.52C16.91 9.91 16.28 9.91 15.89 9.52C15.5 9.13 15.5 8.5 15.89 8.11L17.3 6.7ZM19.5 11H22.5C23.05 11 23.5 11.45 23.5 12C23.5 12.55 23.05 13 22.5 13H19.5C18.95 13 18.5 12.55 18.5 12C18.5 11.45 18.95 11 19.5 11ZM18.71 15.89C19.1 16.28 19.1 16.91 18.71 17.3C18.32 17.69 17.69 17.69 17.3 17.3L15.89 15.89C15.5 15.5 15.5 14.87 15.89 14.48C16.28 14.09 16.91 14.09 17.3 14.48L18.71 15.89ZM13 19.5V22.5C13 23.05 12.55 23.5 12 23.5C11.45 23.5 11 23.05 11 22.5V19.5C11 18.95 11.45 18.5 12 18.5C12.55 18.5 13 18.95 13 19.5ZM8.11 17.3C7.72 17.69 7.09 17.69 6.7 17.3C6.31 16.91 6.31 16.28 6.7 15.89L8.11 14.48C8.5 14.09 9.13 14.09 9.52 14.48C9.91 14.87 9.91 15.5 9.52 15.89L8.11 17.3ZM4.5 12C4.5 12.55 4.05 13 3.5 13H1.5C0.95 13 0.5 12.55 0.5 12C0.5 11.45 0.95 11 1.5 11H3.5C4.05 11 4.5 11.45 4.5 12ZM6.7 8.11C6.31 7.72 6.31 7.09 6.7 6.7C7.09 6.31 7.72 6.31 8.11 6.7L9.52 8.11C9.91 8.5 9.91 9.13 9.52 9.52C9.13 9.91 8.5 9.91 8.11 9.52L6.7 8.11ZM12 8C9.79 8 8 9.79 8 12C8 14.21 9.79 16 12 16C14.21 16 16 14.21 16 12C16 9.79 14.21 8 12 8Z"/>
                    </svg>
                </span>
                <span class="ribbon-item">Black Friday Offer</span>
                <span class="ribbon-star" aria-hidden="true">
                    <svg class="ribbon-star-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.5C12.55 4.5 13 4.05 13 3.5V1.5C13 0.95 12.55 0.5 12 0.5C11.45 0.5 11 0.95 11 1.5V3.5C11 4.05 11.45 4.5 12 4.5ZM17.3 6.7C17.69 6.31 18.32 6.31 18.71 6.7C19.1 7.09 19.1 7.72 18.71 8.11L17.3 9.52C16.91 9.91 16.28 9.91 15.89 9.52C15.5 9.13 15.5 8.5 15.89 8.11L17.3 6.7ZM19.5 11H22.5C23.05 11 23.5 11.45 23.5 12C23.5 12.55 23.05 13 22.5 13H19.5C18.95 13 18.5 12.55 18.5 12C18.5 11.45 18.95 11 19.5 11ZM18.71 15.89C19.1 16.28 19.1 16.91 18.71 17.3C18.32 17.69 17.69 17.69 17.3 17.3L15.89 15.89C15.5 15.5 15.5 14.87 15.89 14.48C16.28 14.09 16.91 14.09 17.3 14.48L18.71 15.89ZM13 19.5V22.5C13 23.05 12.55 23.5 12 23.5C11.45 23.5 11 23.05 11 22.5V19.5C11 18.95 11.45 18.5 12 18.5C12.55 18.5 13 18.95 13 19.5ZM8.11 17.3C7.72 17.69 7.09 17.69 6.7 17.3C6.31 16.91 6.31 16.28 6.7 15.89L8.11 14.48C8.5 14.09 9.13 14.09 9.52 14.48C9.91 14.87 9.91 15.5 9.52 15.89L8.11 17.3ZM4.5 12C4.5 12.55 4.05 13 3.5 13H1.5C0.95 13 0.5 12.55 0.5 12C0.5 11.45 0.95 11 1.5 11H3.5C4.05 11 4.5 11.45 4.5 12ZM6.7 8.11C6.31 7.72 6.31 7.09 6.7 6.7C7.09 6.31 7.72 6.31 8.11 6.7L9.52 8.11C9.91 8.5 9.91 9.13 9.52 9.52C9.13 9.91 8.5 9.91 8.11 9.52L6.7 8.11ZM12 8C9.79 8 8 9.79 8 12C8 14.21 9.79 16 12 16C14.21 16 16 14.21 16 12C16 9.79 14.21 8 12 8Z"/>
                    </svg>
                </span>
                <span class="ribbon-item">The Iconic Collection</span>
                <span class="ribbon-star" aria-hidden="true">
                    <svg class="ribbon-star-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.5C12.55 4.5 13 4.05 13 3.5V1.5C13 0.95 12.55 0.5 12 0.5C11.45 0.5 11 0.95 11 1.5V3.5C11 4.05 11.45 4.5 12 4.5ZM17.3 6.7C17.69 6.31 18.32 6.31 18.71 6.7C19.1 7.09 19.1 7.72 18.71 8.11L17.3 9.52C16.91 9.91 16.28 9.91 15.89 9.52C15.5 9.13 15.5 8.5 15.89 8.11L17.3 6.7ZM19.5 11H22.5C23.05 11 23.5 11.45 23.5 12C23.5 12.55 23.05 13 22.5 13H19.5C18.95 13 18.5 12.55 18.5 12C18.5 11.45 18.95 11 19.5 11ZM18.71 15.89C19.1 16.28 19.1 16.91 18.71 17.3C18.32 17.69 17.69 17.69 17.3 17.3L15.89 15.89C15.5 15.5 15.5 14.87 15.89 14.48C16.28 14.09 16.91 14.09 17.3 14.48L18.71 15.89ZM13 19.5V22.5C13 23.05 12.55 23.5 12 23.5C11.45 23.5 11 23.05 11 22.5V19.5C11 18.95 11.45 18.5 12 18.5C12.55 18.5 13 18.95 13 19.5ZM8.11 17.3C7.72 17.69 7.09 17.69 6.7 17.3C6.31 16.91 6.31 16.28 6.7 15.89L8.11 14.48C8.5 14.09 9.13 14.09 9.52 14.48C9.91 14.87 9.91 15.5 9.52 15.89L8.11 17.3ZM4.5 12C4.5 12.55 4.05 13 3.5 13H1.5C0.95 13 0.5 12.55 0.5 12C0.5 11.45 0.95 11 1.5 11H3.5C4.05 11 4.5 11.45 4.5 12ZM6.7 8.11C6.31 7.72 6.31 7.09 6.7 6.7C7.09 6.31 7.72 6.31 8.11 6.7L9.52 8.11C9.91 8.5 9.91 9.13 9.52 9.52C9.13 9.91 8.5 9.91 8.11 9.52L6.7 8.11ZM12 8C9.79 8 8 9.79 8 12C8 14.21 9.79 16 12 16C14.21 16 16 14.21 16 12C16 9.79 14.21 8 12 8Z"/>
                    </svg>
                </span>
                <span class="ribbon-item">Color In Your Look</span>
                <span class="ribbon-star" aria-hidden="true">
                    <svg class="ribbon-star-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.5C12.55 4.5 13 4.05 13 3.5V1.5C13 0.95 12.55 0.5 12 0.5C11.45 0.5 11 0.95 11 1.5V3.5C11 4.05 11.45 4.5 12 4.5ZM17.3 6.7C17.69 6.31 18.32 6.31 18.71 6.7C19.1 7.09 19.1 7.72 18.71 8.11L17.3 9.52C16.91 9.91 16.28 9.91 15.89 9.52C15.5 9.13 15.5 8.5 15.89 8.11L17.3 6.7ZM19.5 11H22.5C23.05 11 23.5 11.45 23.5 12C23.5 12.55 23.05 13 22.5 13H19.5C18.95 13 18.5 12.55 18.5 12C18.5 11.45 18.95 11 19.5 11ZM18.71 15.89C19.1 16.28 19.1 16.91 18.71 17.3C18.32 17.69 17.69 17.69 17.3 17.3L15.89 15.89C15.5 15.5 15.5 14.87 15.89 14.48C16.28 14.09 16.91 14.09 17.3 14.48L18.71 15.89ZM13 19.5V22.5C13 23.05 12.55 23.5 12 23.5C11.45 23.5 11 23.05 11 22.5V19.5C11 18.95 11.45 18.5 12 18.5C12.55 18.5 13 18.95 13 19.5ZM8.11 17.3C7.72 17.69 7.09 17.69 6.7 17.3C6.31 16.91 6.31 16.28 6.7 15.89L8.11 14.48C8.5 14.09 9.13 14.09 9.52 14.48C9.91 14.87 9.91 15.5 9.52 15.89L8.11 17.3ZM4.5 12C4.5 12.55 4.05 13 3.5 13H1.5C0.95 13 0.5 12.55 0.5 12C0.5 11.45 0.95 11 1.5 11H3.5C4.05 11 4.5 11.45 4.5 12ZM6.7 8.11C6.31 7.72 6.31 7.09 6.7 6.7C7.09 6.31 7.72 6.31 8.11 6.7L9.52 8.11C9.91 8.5 9.91 9.13 9.52 9.52C9.13 9.91 8.5 9.91 8.11 9.52L6.7 8.11ZM12 8C9.79 8 8 9.79 8 12C8 14.21 9.79 16 12 16C14.21 16 16 14.21 16 12C16 9.79 14.21 8 12 8Z"/>
                    </svg>
                </span>
                <span class="ribbon-item">Elegant And Everlasting</span>
                <span class="ribbon-star" aria-hidden="true">
                    <svg class="ribbon-star-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.5C12.55 4.5 13 4.05 13 3.5V1.5C13 0.95 12.55 0.5 12 0.5C11.45 0.5 11 0.95 11 1.5V3.5C11 4.05 11.45 4.5 12 4.5ZM17.3 6.7C17.69 6.31 18.32 6.31 18.71 6.7C19.1 7.09 19.1 7.72 18.71 8.11L17.3 9.52C16.91 9.91 16.28 9.91 15.89 9.52C15.5 9.13 15.5 8.5 15.89 8.11L17.3 6.7ZM19.5 11H22.5C23.05 11 23.5 11.45 23.5 12C23.5 12.55 23.05 13 22.5 13H19.5C18.95 13 18.5 12.55 18.5 12C18.5 11.45 18.95 11 19.5 11ZM18.71 15.89C19.1 16.28 19.1 16.91 18.71 17.3C18.32 17.69 17.69 17.69 17.3 17.3L15.89 15.89C15.5 15.5 15.5 14.87 15.89 14.48C16.28 14.09 16.91 14.09 17.3 14.48L18.71 15.89ZM13 19.5V22.5C13 23.05 12.55 23.5 12 23.5C11.45 23.5 11 23.05 11 22.5V19.5C11 18.95 11.45 18.5 12 18.5C12.55 18.5 13 18.95 13 19.5ZM8.11 17.3C7.72 17.69 7.09 17.69 6.7 17.3C6.31 16.91 6.31 16.28 6.7 15.89L8.11 14.48C8.5 14.09 9.13 14.09 9.52 14.48C9.91 14.87 9.91 15.5 9.52 15.89L8.11 17.3ZM4.5 12C4.5 12.55 4.05 13 3.5 13H1.5C0.95 13 0.5 12.55 0.5 12C0.5 11.45 0.95 11 1.5 11H3.5C4.05 11 4.5 11.45 4.5 12ZM6.7 8.11C6.31 7.72 6.31 7.09 6.7 6.7C7.09 6.31 7.72 6.31 8.11 6.7L9.52 8.11C9.91 8.5 9.91 9.13 9.52 9.52C9.13 9.91 8.5 9.91 8.11 9.52L6.7 8.11ZM12 8C9.79 8 8 9.79 8 12C8 14.21 9.79 16 12 16C14.21 16 16 14.21 16 12C16 9.79 14.21 8 12 8Z"/>
                    </svg>
                </span>
                <span class="ribbon-item">Black Friday Offer</span>
                <span class="ribbon-star" aria-hidden="true">
                    <svg class="ribbon-star-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.5C12.55 4.5 13 4.05 13 3.5V1.5C13 0.95 12.55 0.5 12 0.5C11.45 0.5 11 0.95 11 1.5V3.5C11 4.05 11.45 4.5 12 4.5ZM17.3 6.7C17.69 6.31 18.32 6.31 18.71 6.7C19.1 7.09 19.1 7.72 18.71 8.11L17.3 9.52C16.91 9.91 16.28 9.91 15.89 9.52C15.5 9.13 15.5 8.5 15.89 8.11L17.3 6.7ZM19.5 11H22.5C23.05 11 23.5 11.45 23.5 12C23.5 12.55 23.05 13 22.5 13H19.5C18.95 13 18.5 12.55 18.5 12C18.5 11.45 18.95 11 19.5 11ZM18.71 15.89C19.1 16.28 19.1 16.91 18.71 17.3C18.32 17.69 17.69 17.69 17.3 17.3L15.89 15.89C15.5 15.5 15.5 14.87 15.89 14.48C16.28 14.09 16.91 14.09 17.3 14.48L18.71 15.89ZM13 19.5V22.5C13 23.05 12.55 23.5 12 23.5C11.45 23.5 11 23.05 11 22.5V19.5C11 18.95 11.45 18.5 12 18.5C12.55 18.5 13 18.95 13 19.5ZM8.11 17.3C7.72 17.69 7.09 17.69 6.7 17.3C6.31 16.91 6.31 16.28 6.7 15.89L8.11 14.48C8.5 14.09 9.13 14.09 9.52 14.48C9.91 14.87 9.91 15.5 9.52 15.89L8.11 17.3ZM4.5 12C4.5 12.55 4.05 13 3.5 13H1.5C0.95 13 0.5 12.55 0.5 12C0.5 11.45 0.95 11 1.5 11H3.5C4.05 11 4.5 11.45 4.5 12ZM6.7 8.11C6.31 7.72 6.31 7.09 6.7 6.7C7.09 6.31 7.72 6.31 8.11 6.7L9.52 8.11C9.91 8.5 9.91 9.13 9.52 9.52C9.13 9.91 8.5 9.91 8.11 9.52L6.7 8.11ZM12 8C9.79 8 8 9.79 8 12C8 14.21 9.79 16 12 16C14.21 16 16 14.21 16 12C16 9.79 14.21 8 12 8Z"/>
                    </svg>
                </span>
                <span class="ribbon-item">The Iconic Collection</span>
                <span class="ribbon-star" aria-hidden="true">
                    <svg class="ribbon-star-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.5C12.55 4.5 13 4.05 13 3.5V1.5C13 0.95 12.55 0.5 12 0.5C11.45 0.5 11 0.95 11 1.5V3.5C11 4.05 11.45 4.5 12 4.5ZM17.3 6.7C17.69 6.31 18.32 6.31 18.71 6.7C19.1 7.09 19.1 7.72 18.71 8.11L17.3 9.52C16.91 9.91 16.28 9.91 15.89 9.52C15.5 9.13 15.5 8.5 15.89 8.11L17.3 6.7ZM19.5 11H22.5C23.05 11 23.5 11.45 23.5 12C23.5 12.55 23.05 13 22.5 13H19.5C18.95 13 18.5 12.55 18.5 12C18.5 11.45 18.95 11 19.5 11ZM18.71 15.89C19.1 16.28 19.1 16.91 18.71 17.3C18.32 17.69 17.69 17.69 17.3 17.3L15.89 15.89C15.5 15.5 15.5 14.87 15.89 14.48C16.28 14.09 16.91 14.09 17.3 14.48L18.71 15.89ZM13 19.5V22.5C13 23.05 12.55 23.5 12 23.5C11.45 23.5 11 23.05 11 22.5V19.5C11 18.95 11.45 18.5 12 18.5C12.55 18.5 13 18.95 13 19.5ZM8.11 17.3C7.72 17.69 7.09 17.69 6.7 17.3C6.31 16.91 6.31 16.28 6.7 15.89L8.11 14.48C8.5 14.09 9.13 14.09 9.52 14.48C9.91 14.87 9.91 15.5 9.52 15.89L8.11 17.3ZM4.5 12C4.5 12.55 4.05 13 3.5 13H1.5C0.95 13 0.5 12.55 0.5 12C0.5 11.45 0.95 11 1.5 11H3.5C4.05 11 4.5 11.45 4.5 12ZM6.7 8.11C6.31 7.72 6.31 7.09 6.7 6.7C7.09 6.31 7.72 6.31 8.11 6.7L9.52 8.11C9.91 8.5 9.91 9.13 9.52 9.52C9.13 9.91 8.5 9.91 8.11 9.52L6.7 8.11ZM12 8C9.79 8 8 9.79 8 12C8 14.21 9.79 16 12 16C14.21 16 16 14.21 16 12C16 9.79 14.21 8 12 8Z"/>
                    </svg>
                </span>
                <span class="ribbon-item">Color In Your Look</span>
                <span class="ribbon-star" aria-hidden="true">
                    <svg class="ribbon-star-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.5C12.55 4.5 13 4.05 13 3.5V1.5C13 0.95 12.55 0.5 12 0.5C11.45 0.5 11 0.95 11 1.5V3.5C11 4.05 11.45 4.5 12 4.5ZM17.3 6.7C17.69 6.31 18.32 6.31 18.71 6.7C19.1 7.09 19.1 7.72 18.71 8.11L17.3 9.52C16.91 9.91 16.28 9.91 15.89 9.52C15.5 9.13 15.5 8.5 15.89 8.11L17.3 6.7ZM19.5 11H22.5C23.05 11 23.5 11.45 23.5 12C23.5 12.55 23.05 13 22.5 13H19.5C18.95 13 18.5 12.55 18.5 12C18.5 11.45 18.95 11 19.5 11ZM18.71 15.89C19.1 16.28 19.1 16.91 18.71 17.3C18.32 17.69 17.69 17.69 17.3 17.3L15.89 15.89C15.5 15.5 15.5 14.87 15.89 14.48C16.28 14.09 16.91 14.09 17.3 14.48L18.71 15.89ZM13 19.5V22.5C13 23.05 12.55 23.5 12 23.5C11.45 23.5 11 23.05 11 22.5V19.5C11 18.95 11.45 18.5 12 18.5C12.55 18.5 13 18.95 13 19.5ZM8.11 17.3C7.72 17.69 7.09 17.69 6.7 17.3C6.31 16.91 6.31 16.28 6.7 15.89L8.11 14.48C8.5 14.09 9.13 14.09 9.52 14.48C9.91 14.87 9.91 15.5 9.52 15.89L8.11 17.3ZM4.5 12C4.5 12.55 4.05 13 3.5 13H1.5C0.95 13 0.5 12.55 0.5 12C0.5 11.45 0.95 11 1.5 11H3.5C4.05 11 4.5 11.45 4.5 12ZM6.7 8.11C6.31 7.72 6.31 7.09 6.7 6.7C7.09 6.31 7.72 6.31 8.11 6.7L9.52 8.11C9.91 8.5 9.91 9.13 9.52 9.52C9.13 9.91 8.5 9.91 8.11 9.52L6.7 8.11ZM12 8C9.79 8 8 9.79 8 12C8 14.21 9.79 16 12 16C14.21 16 16 14.21 16 12C16 9.79 14.21 8 12 8Z"/>
                    </svg>
                </span>
            </div>

            <!-- Second Identical Group for Seamless Infinite Loop -->
            <div class="promo-ribbon-group" aria-hidden="true">
                <span class="ribbon-item">Elegant And Everlasting</span>
                <span class="ribbon-star">
                    <svg class="ribbon-star-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.5C12.55 4.5 13 4.05 13 3.5V1.5C13 0.95 12.55 0.5 12 0.5C11.45 0.5 11 0.95 11 1.5V3.5C11 4.05 11.45 4.5 12 4.5ZM17.3 6.7C17.69 6.31 18.32 6.31 18.71 6.7C19.1 7.09 19.1 7.72 18.71 8.11L17.3 9.52C16.91 9.91 16.28 9.91 15.89 9.52C15.5 9.13 15.5 8.5 15.89 8.11L17.3 6.7ZM19.5 11H22.5C23.05 11 23.5 11.45 23.5 12C23.5 12.55 23.05 13 22.5 13H19.5C18.95 13 18.5 12.55 18.5 12C18.5 11.45 18.95 11 19.5 11ZM18.71 15.89C19.1 16.28 19.1 16.91 18.71 17.3C18.32 17.69 17.69 17.69 17.3 17.3L15.89 15.89C15.5 15.5 15.5 14.87 15.89 14.48C16.28 14.09 16.91 14.09 17.3 14.48L18.71 15.89ZM13 19.5V22.5C13 23.05 12.55 23.5 12 23.5C11.45 23.5 11 23.05 11 22.5V19.5C11 18.95 11.45 18.5 12 18.5C12.55 18.5 13 18.95 13 19.5ZM8.11 17.3C7.72 17.69 7.09 17.69 6.7 17.3C6.31 16.91 6.31 16.28 6.7 15.89L8.11 14.48C8.5 14.09 9.13 14.09 9.52 14.48C9.91 14.87 9.91 15.5 9.52 15.89L8.11 17.3ZM4.5 12C4.5 12.55 4.05 13 3.5 13H1.5C0.95 13 0.5 12.55 0.5 12C0.5 11.45 0.95 11 1.5 11H3.5C4.05 11 4.5 11.45 4.5 12ZM6.7 8.11C6.31 7.72 6.31 7.09 6.7 6.7C7.09 6.31 7.72 6.31 8.11 6.7L9.52 8.11C9.91 8.5 9.91 9.13 9.52 9.52C9.13 9.91 8.5 9.91 8.11 9.52L6.7 8.11ZM12 8C9.79 8 8 9.79 8 12C8 14.21 9.79 16 12 16C14.21 16 16 14.21 16 12C16 9.79 14.21 8 12 8Z"/>
                    </svg>
                </span>
                <span class="ribbon-item">Black Friday Offer</span>
                <span class="ribbon-star">
                    <svg class="ribbon-star-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.5C12.55 4.5 13 4.05 13 3.5V1.5C13 0.95 12.55 0.5 12 0.5C11.45 0.5 11 0.95 11 1.5V3.5C11 4.05 11.45 4.5 12 4.5ZM17.3 6.7C17.69 6.31 18.32 6.31 18.71 6.7C19.1 7.09 19.1 7.72 18.71 8.11L17.3 9.52C16.91 9.91 16.28 9.91 15.89 9.52C15.5 9.13 15.5 8.5 15.89 8.11L17.3 6.7ZM19.5 11H22.5C23.05 11 23.5 11.45 23.5 12C23.5 12.55 23.05 13 22.5 13H19.5C18.95 13 18.5 12.55 18.5 12C18.5 11.45 18.95 11 19.5 11ZM18.71 15.89C19.1 16.28 19.1 16.91 18.71 17.3C18.32 17.69 17.69 17.69 17.3 17.3L15.89 15.89C15.5 15.5 15.5 14.87 15.89 14.48C16.28 14.09 16.91 14.09 17.3 14.48L18.71 15.89ZM13 19.5V22.5C13 23.05 12.55 23.5 12 23.5C11.45 23.5 11 23.05 11 22.5V19.5C11 18.95 11.45 18.5 12 18.5C12.55 18.5 13 18.95 13 19.5ZM8.11 17.3C7.72 17.69 7.09 17.69 6.7 17.3C6.31 16.91 6.31 16.28 6.7 15.89L8.11 14.48C8.5 14.09 9.13 14.09 9.52 14.48C9.91 14.87 9.91 15.5 9.52 15.89L8.11 17.3ZM4.5 12C4.5 12.55 4.05 13 3.5 13H1.5C0.95 13 0.5 12.55 0.5 12C0.5 11.45 0.95 11 1.5 11H3.5C4.05 11 4.5 11.45 4.5 12ZM6.7 8.11C6.31 7.72 6.31 7.09 6.7 6.7C7.09 6.31 7.72 6.31 8.11 6.7L9.52 8.11C9.91 8.5 9.91 9.13 9.52 9.52C9.13 9.91 8.5 9.91 8.11 9.52L6.7 8.11ZM12 8C9.79 8 8 9.79 8 12C8 14.21 9.79 16 12 16C14.21 16 16 14.21 16 12C16 9.79 14.21 8 12 8Z"/>
                    </svg>
                </span>
                <span class="ribbon-item">The Iconic Collection</span>
                <span class="ribbon-star">
                    <svg class="ribbon-star-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.5C12.55 4.5 13 4.05 13 3.5V1.5C13 0.95 12.55 0.5 12 0.5C11.45 0.5 11 0.95 11 1.5V3.5C11 4.05 11.45 4.5 12 4.5ZM17.3 6.7C17.69 6.31 18.32 6.31 18.71 6.7C19.1 7.09 19.1 7.72 18.71 8.11L17.3 9.52C16.91 9.91 16.28 9.91 15.89 9.52C15.5 9.13 15.5 8.5 15.89 8.11L17.3 6.7ZM19.5 11H22.5C23.05 11 23.5 11.45 23.5 12C23.5 12.55 23.05 13 22.5 13H19.5C18.95 13 18.5 12.55 18.5 12C18.5 11.45 18.95 11 19.5 11ZM18.71 15.89C19.1 16.28 19.1 16.91 18.71 17.3C18.32 17.69 17.69 17.69 17.3 17.3L15.89 15.89C15.5 15.5 15.5 14.87 15.89 14.48C16.28 14.09 16.91 14.09 17.3 14.48L18.71 15.89ZM13 19.5V22.5C13 23.05 12.55 23.5 12 23.5C11.45 23.5 11 23.05 11 22.5V19.5C11 18.95 11.45 18.5 12 18.5C12.55 18.5 13 18.95 13 19.5ZM8.11 17.3C7.72 17.69 7.09 17.69 6.7 17.3C6.31 16.91 6.31 16.28 6.7 15.89L8.11 14.48C8.5 14.09 9.13 14.09 9.52 14.48C9.91 14.87 9.91 15.5 9.52 15.89L8.11 17.3ZM4.5 12C4.5 12.55 4.05 13 3.5 13H1.5C0.95 13 0.5 12.55 0.5 12C0.5 11.45 0.95 11 1.5 11H3.5C4.05 11 4.5 11.45 4.5 12ZM6.7 8.11C6.31 7.72 6.31 7.09 6.7 6.7C7.09 6.31 7.72 6.31 8.11 6.7L9.52 8.11C9.91 8.5 9.91 9.13 9.52 9.52C9.13 9.91 8.5 9.91 8.11 9.52L6.7 8.11ZM12 8C9.79 8 8 9.79 8 12C8 14.21 9.79 16 12 16C14.21 16 16 14.21 16 12C16 9.79 14.21 8 12 8Z"/>
                    </svg>
                </span>
                <span class="ribbon-item">Color In Your Look</span>
                <span class="ribbon-star">
                    <svg class="ribbon-star-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4.5C12.55 4.5 13 4.05 13 3.5V1.5C13 0.95 12.55 0.5 12 0.5C11.45 0.5 11 0.95 11 1.5V3.5C11 4.05 11.45 4.5 12 4.5ZM17.3 6.7C17.69 6.31 18.32 6.31 18.71 6.7C19.1 7.09 19.1 7.72 18.71 8.11L17.3 9.52C16.91 9.91 16.28 9.91 15.89 9.52C15.5 9.13 15.5 8.5 15.89 8.11L17.3 6.7ZM19.5 11H22.5C23.05 11 23.5 11.45 23.5 12C23.5 12.55 23.05 13 22.5 13H19.5C18.95 13 18.5 12.55 18.5 12C18.5 11.45 18.95 11 19.5 11ZM18.71 15.89C19.1 16.28 19.1 16.91 18.71 17.3C18.32 17.69 17.69 17.69 17.3 17.3L15.89 15.89C15.5 15.5 15.5 14.87 15.89 14.48C16.28 14.09 16.91 14.09 17.3 14.48L18.71 15.89ZM13 19.5V22.5C13 23.05 12.55 23.5 12 23.5C11.45 23.5 11 23.05 11 22.5V19.5C11 18.95 11.45 18.5 12 18.5C12.55 18.5 13 18.95 13 19.5ZM8.11 17.3C7.72 17.69 7.09 17.69 6.7 17.3C6.31 16.91 6.31 16.28 6.7 15.89L8.11 14.48C8.5 14.09 9.13 14.09 9.52 14.48C9.91 14.87 9.91 15.5 9.52 15.89L8.11 17.3ZM4.5 12C4.5 12.55 4.05 13 3.5 13H1.5C0.95 13 0.5 12.55 0.5 12C0.5 11.45 0.95 11 1.5 11H3.5C4.05 11 4.5 11.45 4.5 12ZM6.7 8.11C6.31 7.72 6.31 7.09 6.7 6.7C7.09 6.31 7.72 6.31 8.11 6.7L9.52 8.11C9.91 8.5 9.91 9.13 9.52 9.52C9.13 9.91 8.5 9.91 8.11 9.52L6.7 8.11ZM12 8C9.79 8 8 9.79 8 12C8 14.21 9.79 16 12 16C14.21 16 16 14.21 16 12C16 9.79 14.21 8 12 8Z"/>
                    </svg>
                </span>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
