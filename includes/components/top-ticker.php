<?php
/**
 * Top Announcement Marquee Ticker
 * Seamless scrolling bar at the very top of the website.
 */
$base_path = $base_path ?? './';
$is_luxury_shell = (strpos($_SERVER['PHP_SELF'] ?? '', '/admin/') === false);
if ($is_luxury_shell):
    $tickerLoggedIn = class_exists('\App\Services\AuthService') && \App\Services\AuthService::check();
    $tickerUser = $tickerLoggedIn ? \App\Services\AuthService::user() : null;
?>
<div class="hl-topbar" role="region" aria-label="Announcements">
    <div class="hl-topbar-inner">
        <div class="hl-topbar-center">
            <span class="hl-topbar-spark" aria-hidden="true">&#9670;</span>
            Complimentary Insured Delivery Across Pakistan <span class="hl-topbar-sep">&bull;</span> Western &amp; Heritage Fine Jewellery
            <span class="hl-topbar-spark" aria-hidden="true">&#9670;</span>
        </div>
        <div class="hl-topbar-right">
            <?php if ($tickerLoggedIn): ?>
                <span><?= e($tickerUser['full_name'] ?? 'My Account') ?></span>
                <span class="hl-topbar-sep">|</span>
                <button type="button" class="header-logout-trigger">Logout</button>
            <?php else: ?>
                <a href="<?= $base_path ?>pages/login.php">Login</a>
                <span class="hl-topbar-sep">|</span>
                <a href="<?= $base_path ?>pages/register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php else: ?>
<div class="site-top-ticker" role="region" aria-label="Announcements">
    <div class="site-top-ticker-track">
        <!-- First Group -->
        <div class="top-ticker-group">
            <span class="ticker-item">REGISTER TO ENJOY 10% OFF* YOUR FIRST ONLINE ORDER</span>
            <span class="ticker-star" aria-hidden="true">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">FREE DELIVERY FOR NEXT 3 ORDERS</span>
            <span class="ticker-star" aria-hidden="true">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">20% OFF MOST LOVED - NEW LINES ADDED</span>
            <span class="ticker-star" aria-hidden="true">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">UP TO 30% OFF EVERYTHING</span>
            <span class="ticker-star" aria-hidden="true">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">REGISTER TO ENJOY 10% OFF* YOUR FIRST ONLINE ORDER</span>
            <span class="ticker-star" aria-hidden="true">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">FREE DELIVERY FOR NEXT 3 ORDERS</span>
            <span class="ticker-star" aria-hidden="true">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">20% OFF MOST LOVED - NEW LINES ADDED</span>
            <span class="ticker-star" aria-hidden="true">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">UP TO 30% OFF EVERYTHING</span>
            <span class="ticker-star" aria-hidden="true">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
        </div>

        <!-- Second Identical Group for Seamless Infinite Scrolling -->
        <div class="top-ticker-group" aria-hidden="true">
            <span class="ticker-item">REGISTER TO ENJOY 10% OFF* YOUR FIRST ONLINE ORDER</span>
            <span class="ticker-star">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">FREE DELIVERY FOR NEXT 3 ORDERS</span>
            <span class="ticker-star">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">20% OFF MOST LOVED - NEW LINES ADDED</span>
            <span class="ticker-star">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">UP TO 30% OFF EVERYTHING</span>
            <span class="ticker-star">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">REGISTER TO ENJOY 10% OFF* YOUR FIRST ONLINE ORDER</span>
            <span class="ticker-star">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">FREE DELIVERY FOR NEXT 3 ORDERS</span>
            <span class="ticker-star">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">20% OFF MOST LOVED - NEW LINES ADDED</span>
            <span class="ticker-star">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
            <span class="ticker-item">UP TO 30% OFF EVERYTHING</span>
            <span class="ticker-star">
                <svg class="ticker-star-icon" width="13" height="13" viewBox="0 0 24 24" fill="#CB9274" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0L13.8 8.2L20.5 3.5L16.8 11L24 12L16.8 13L20.5 20.5L13.8 15.8L12 24L10.2 15.8L3.5 20.5L7.2 13L0 12L7.2 11L3.5 3.5L10.2 8.2L12 0Z"/>
                </svg>
            </span>
        </div>
    </div>
</div>
<?php endif; ?>
