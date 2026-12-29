<?php
/**
 * Global Header Include
 * Lorem Ipsum Store
 */
if (!defined('BIJOUX_APP')) {
    require_once __DIR__ . '/config.php';
}
$base_path = resolve_base_path($base_path ?? null);
$page_title = $page_title ?? (SITE_NAME . ' – ' . SITE_TAGLINE);
$body_class = $body_class ?? '';
$is_sub_luxury = (!in_array(($current_page ?? ''), ['home', 'about'], true))
    && (strpos($_SERVER['PHP_SELF'] ?? '', '/admin/') === false);
if ($is_sub_luxury) {
    $body_class = trim($body_class . ' page-home-luxury page-luxury-sub');
    $existingCss = isset($page_css) ? (is_array($page_css) ? $page_css : [$page_css]) : [];
    $page_css = array_values(array_unique(array_merge($existingCss, ['home-luxury.css?v=6', 'pages-luxury.css?v=1'])));
}
$site_logo_url = $base_path . e(SITE_LOGO_PATH);
$site_brand_short = ucfirst(strtolower(explode(' ', trim(SITE_NAME))[0] ?: 'Jarwaya'));
?>
<!DOCTYPE html>
<html lang="en-US" class="no-js">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= e($page_title) ?></title>
    <meta name="robots" content="max-image-preview:large" />

    <!-- Favicons -->
    <link rel="shortcut icon" href="<?= $base_path ?>assets/images/favicons/cropped-favicon-32x32.png?v=4" type="image/png" />
    <link rel="icon" href="<?= $base_path ?>assets/images/favicons/cropped-favicon-32x32.png?v=4" sizes="32x32" type="image/png" />
    <link rel="icon" href="<?= $base_path ?>assets/images/favicons/cropped-favicon-192x192.png?v=4" sizes="192x192" type="image/png" />
    <link rel="apple-touch-icon" href="<?= $base_path ?>assets/images/favicons/cropped-favicon-180x180.png?v=4" />

    <!-- Typography & Fonts -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/montserrat.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/sortsmillgoudy.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/jomolhari.css" media="all" />

    <!-- Icon Fonts -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/fontawesome.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/all.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/brands.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/solid.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/v4-shims.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/elementor-icons.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/theme-icons.css" media="all" />

    <!-- WooCommerce Styles -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/woocommerce-layout.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/woocommerce-smallscreen.css" media="only screen and (max-width: 768px)" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/woocommerce.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/wc-gc.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/wc-small-screen.css" media="only screen and (max-width: 768px)" />

    <!-- Elementor Core Styles -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/elementor-frontend.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/post-4.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/theme-all.css" media="all" />

    <!-- Responsive Layouts -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/layout-max.css" media="(min-width: 1025px)" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/layout-max-low.css" media="(min-width: 1025px) and (max-width: 1260px)" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/layout-below-max.css" media="(max-width: 1024px)" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/layout-small.css" media="(max-width: 767px)" />

    <!-- Components: Header, Footer & Global Popups -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/post-13.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/post-998.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/popup.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/post-206.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/post-1122.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/post-7362.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/post-7405.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/post-7415.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/post-1628.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/post-1621.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/post-1635.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/post-1640.css" media="all" />

    <!-- Elementor Widget Styles & Animations -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/widget-nav-menu.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/widget-image.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/widget-heading.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/widget-tabs.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/widget-icon-list.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/widget-spacer.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/widget-social-icons.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/widget-woocommerce-products.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/widget-woocommerce-categories.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/widget-woocommerce-menu-cart.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/sticky.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/motion-fx.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/apple-webkit.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/fadeIn.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/fadeInDown.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/slideInUp.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/zoomIn.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/e-animation-shrink.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/e-animation-float.min.css" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/nav-toggle.css?v=3" media="all" />
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/theme-custom.css?v=10" media="all" />

    <!-- Page Specific Stylesheets -->
    <?php if (!empty($page_css)): ?>
    <?php foreach ((array)$page_css as $css_file): ?>
        <?php $css_href = (strpos((string)$css_file, '?') === false) ? ($css_file . '?v=2') : $css_file; ?>
        <link rel="stylesheet" href="<?= $base_path ?>assets/css/<?= e($css_href) ?>" media="all" />
    <?php endforeach; ?>
    <?php endif; ?>

    <!-- Theme Variables & Options -->
    <style id="vamtam-theme-options">
        body {
            --vamtam-body-link-regular: #30373E;
            --vamtam-body-link-visited: #30373E;
            --vamtam-body-link-hover: #CB9274;
            --vamtam-body-link-active: #CB9274;
            --vamtam-body-background-color: #F6F4F2;
            --vamtam-btn-text-color: #051F34;
            --vamtam-btn-hover-text-color: #FFFFFF;
            --vamtam-btn-bg-color: #FFFFFF;
            --vamtam-btn-hover-bg-color: #051F34;
            --vamtam-btn-border-radius: 0px 0px 0px 0px;
            --vamtam-icon-theme-arrow-right: '\e900';
            --vamtam-icon-search: '\e901';
            --vamtam-icon-plus: '\e902';
            --vamtam-icon-minus: '\e903';
            --vamtam-icon-shopping-bag: '\e904';
            --vamtam-icon-side-menu: '\e905';
            --vamtam-icon-close: '\e906';
            --vamtam-loading-animation: url('<?= $base_path ?>assets/images/theme/loader-ring.gif');
        }
    </style>

    <!-- Core Head Scripts -->
    <script id="jquery-core-js" src="<?= $base_path ?>assets/js/jquery.min.js"></script>
    <script id="jquery-migrate-js" src="<?= $base_path ?>assets/js/jquery-migrate.min.js" defer></script>
    <script id="wc-jquery-blockui-js" src="<?= $base_path ?>assets/js/jquery.blockUI.min.js" defer></script>
    <script id="wc-add-to-cart-js-extra">
        var wc_add_to_cart_params = {
            "ajax_url": "<?= $base_path ?>shop/cart.php",
            "wc_ajax_url": "<?= $base_path ?>shop/cart.php?wc-ajax=%%endpoint%%",
            "i18n_view_cart": "View cart",
            "cart_url": "<?= $base_path ?>shop/cart.php",
            "is_cart": "",
            "cart_redirect_after_add": "no"
        };
    </script>
    <script id="wc-add-to-cart-js" src="<?= $base_path ?>assets/js/add-to-cart.min.js" defer></script>
    <script id="wc-js-cookie-js" src="<?= $base_path ?>assets/js/js.cookie.min.js" defer></script>
    <script id="woocommerce-js-extra">
        var woocommerce_params = {
            "ajax_url": "<?= $base_path ?>shop/cart.php",
            "wc_ajax_url": "<?= $base_path ?>shop/cart.php?wc-ajax=%%endpoint%%",
            "i18n_password_show": "Show password",
            "i18n_password_hide": "Hide password"
        };
    </script>
    <script id="woocommerce-js" src="<?= $base_path ?>assets/js/woocommerce.min.js" defer></script>
    <script id="font-awesome-4-shim-js" src="<?= $base_path ?>assets/js/v4-shims.min.js" defer></script>

    <?php if (!empty($extra_head)) echo $extra_head; ?>
</head>
<body class="<?= e($body_class) ?>">
    <div id="top"></div>
    <?php
    if (!class_exists('\App\Services\AuthService')) {
        require_once __DIR__ . '/../app/Services/AuthService.php';
    }
    $header_is_logged_in = \App\Services\AuthService::check();
    $header_logged_user = $header_is_logged_in ? \App\Services\AuthService::user() : null;
    $header_categories = function_exists('get_catalog_categories') ? get_catalog_categories() : [];
    $header_uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
    $header_script = basename((string) ($_SERVER['PHP_SELF'] ?? ''));

    $is_home_nav = ($current_page ?? '') === 'home' || ($header_script === 'index.php' && strpos($header_uri, '/pages/') === false && strpos($header_uri, '/shop/') === false && strpos($header_uri, '/blog/') === false);
    $is_about_nav = ($current_page ?? '') === 'about' || strpos($header_uri, 'about.php') !== false;
    $is_contact_nav = ($current_page ?? '') === 'contact' || strpos($header_uri, 'contact.php') !== false;
    $is_shop_nav = in_array(($current_page ?? ''), ['collections', 'shop'], true) && strpos($header_uri, '/categories/') === false;

    $session_cart_qty = 0;
    if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $cartEntry) {
            $session_cart_qty += is_array($cartEntry) ? max(0, (int) ($cartEntry['qty'] ?? $cartEntry['quantity'] ?? 1)) : max(0, (int) $cartEntry);
        }
    }
    ?>

    <!-- Unified Dynamic Top Announcement & Account Bar -->
    <div class="hl-topbar" role="region" aria-label="Announcements">
        <div class="hl-topbar-inner">
            <div class="hl-topbar-center">
                <span class="hl-topbar-spark" aria-hidden="true">&#9670;</span>
                <?= SITE_ANNOUNCEMENT ?>
                <span class="hl-topbar-spark" aria-hidden="true">&#9670;</span>
            </div>
            <div class="hl-topbar-right">
                <?php if ($header_is_logged_in): ?>
                    <span><?= e($header_logged_user['full_name'] ?? 'My Account') ?></span>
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

    <!-- Unified Dynamic Brand Header & Navigation (Single File Used By Every Page) -->
    <header class="site-header">
        <div class="hl-header-inner">
            <a href="<?= $base_path ?>index.php" class="hl-brand-link" aria-label="<?= e(SITE_NAME) ?> Home">
                <img src="<?= $site_logo_url ?>" alt="<?= e(SITE_NAME) ?>" class="hl-brand-mark" width="100" height="100">
            </a>

            <nav class="hl-nav-center" aria-label="Main Navigation">
                <ul class="hl-nav-list">
                    <li class="hl-nav-item">
                        <a href="<?= $base_path ?>index.php" class="hl-nav-link <?= $is_home_nav ? 'active' : '' ?>">Home</a>
                    </li>
                    <li class="hl-nav-item">
                        <a href="<?= $base_path ?>shop/index.php" class="hl-nav-link <?= $is_shop_nav ? 'active' : '' ?>">
                            Shop <span aria-hidden="true" style="font-size: 9px; opacity: 0.75;">&#9662;</span>
                        </a>
                        <ul class="hl-nav-dropdown">
                            <li><a href="<?= $base_path ?>shop/index.php">All Jewellery</a></li>
                            <li><a href="<?= $base_path ?>shop/collections/index.php">Curated Collections</a></li>
                            <?php foreach ($header_categories as $navCat): ?>
                                <li><a href="<?= e(category_url((string)($navCat->slug ?? ''))) ?>"><?= e((string)($navCat->name ?? '')) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <?php foreach (array_slice($header_categories, 0, 4) as $topCat): ?>
                        <?php
                        $catSlug = (string) ($topCat->slug ?? '');
                        $isCatActive = $catSlug !== '' && (strpos($header_uri, '/' . $catSlug) !== false || (($_GET['category'] ?? '') === $catSlug) || (($_GET['slug'] ?? '') === $catSlug));
                        ?>
                        <li class="hl-nav-item">
                            <a href="<?= e(category_url($catSlug)) ?>" class="hl-nav-link <?= $isCatActive ? 'active' : '' ?>"><?= e((string)($topCat->name ?? '')) ?></a>
                        </li>
                    <?php endforeach; ?>
                    <li class="hl-nav-item">
                        <a href="<?= $base_path ?>pages/about.php" class="hl-nav-link <?= $is_about_nav ? 'active' : '' ?>">Our Story</a>
                    </li>
                    <li class="hl-nav-item">
                        <a href="<?= $base_path ?>pages/contact.php" class="hl-nav-link <?= $is_contact_nav ? 'active' : '' ?>">Concierge</a>
                    </li>
                </ul>
            </nav>

            <div class="hl-header-right">
                <div id="site-header-search" class="hl-inline-search-wrap" data-base-path="<?= $base_path ?>">
                    <form action="<?= $base_path ?>shop/index.php" method="GET" class="hl-inline-search-form" role="search">
                        <input
                            type="search"
                            name="q"
                            id="header-search-input"
                            class="hl-inline-search-input"
                            placeholder="Search jewellery..."
                            autocomplete="off"
                            aria-label="Search jewellery"
                        >
                        <button type="submit" class="hl-inline-search-btn" aria-label="Search">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7.5"></circle>
                                <line x1="21" y1="21" x2="16.5" y2="16.5"></line>
                            </svg>
                        </button>
                    </form>
                    <div id="header-search-results" class="site-header-search-results" aria-live="polite"></div>
                </div>

                <a href="<?= $base_path ?>shop/collections/index.php" class="site-action-btn wishlist-btn" aria-label="Wishlist" title="Collections &amp; Wishlist">
                    <i class="far fa-heart" aria-hidden="true"></i>
                </a>

                <?php if ($header_is_logged_in): ?>
                    <button type="button" class="site-action-btn logout-btn header-logout-trigger" id="header-logout-btn" aria-label="Logout" title="Logout (<?= e($header_logged_user['full_name'] ?? 'Account') ?>)">
                        <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                    </button>
                <?php else: ?>
                    <a href="<?= $base_path ?>pages/login.php" class="site-action-btn login-btn account-btn" aria-label="Sign In / Account" title="Sign In / Account">
                        <i class="far fa-user" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>

                <div class="elementor-menu-cart__toggle cart-toggle-wrap">
                    <a id="elementor-menu-cart__toggle_button" href="<?= $base_path ?>shop/cart.php" class="cart-toggle-btn elementor-menu-cart__toggle_button" aria-label="Shopping Cart" aria-expanded="false" title="Shopping Bag">
                        <span class="cart-icon-wrap elementor-button-icon">
                            <span class="cart-badge elementor-button-icon-qty" data-counter="<?= $session_cart_qty ?>"><?= $session_cart_qty ?></span>
                            <i class="e-toggle-cart-custom-icon vamtamtheme- vamtam-theme-shopping-bag" aria-hidden="true"></i>
                        </span>
                    </a>
                </div>

                <button type="button" class="elementor-menu-toggle mobile-nav-toggle" aria-label="Toggle Mobile Menu" aria-expanded="false">
                    <i class="elementor-menu-toggle__icon--open fas fa-bars" aria-hidden="true"></i>
                    <i class="elementor-menu-toggle__icon--close fas fa-times" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Mobile & Tablet Dynamic Navigation Drawer -->
        <nav class="elementor-nav-menu--dropdown elementor-nav-menu__container" aria-hidden="true">
            <ul id="mobile-menu-main" class="elementor-nav-menu">
                <li class="menu-item">
                    <a href="#" class="elementor-item mobile-search-trigger">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="margin-right: 8px; vertical-align: middle;">
                            <circle cx="11" cy="11" r="7.5"></circle>
                            <line x1="21" y1="21" x2="16.5" y2="16.5"></line>
                        </svg>
                        Search
                    </a>
                </li>
                <li class="menu-item">
                    <a href="<?= $base_path ?>index.php" class="elementor-item">Home</a>
                </li>
                <li class="menu-item menu-item-has-children">
                    <a href="<?= $base_path ?>shop/index.php" class="elementor-item">
                        Shop
                        <span class="sub-arrow"><i class="fas fa-caret-down" aria-hidden="true"></i></span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="<?= $base_path ?>shop/index.php" class="elementor-sub-item">All Products</a></li>
                        <?php foreach ($header_categories as $mobCat): ?>
                            <li><a href="<?= e(category_url((string)($mobCat->slug ?? ''))) ?>" class="elementor-sub-item"><?= e((string)($mobCat->name ?? '')) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="menu-item">
                    <a href="<?= $base_path ?>shop/collections/index.php" class="elementor-item">Collections</a>
                </li>
                <li class="menu-item menu-item-has-children">
                    <a href="#" class="elementor-item">
                        Pages
                        <span class="sub-arrow"><i class="fas fa-caret-down" aria-hidden="true"></i></span>
                    </a>
                    <ul class="sub-menu">
                        <?php if ($header_is_logged_in): ?>
                            <li><a href="#" class="elementor-sub-item mobile-logout-trigger"><i class="fas fa-sign-out-alt" aria-hidden="true"></i> Logout (<?= e($header_logged_user['full_name'] ?? 'Account') ?>)</a></li>
                        <?php else: ?>
                            <li><a href="<?= $base_path ?>pages/login.php" class="elementor-sub-item">Sign In / Account</a></li>
                        <?php endif; ?>
                        <li><a href="<?= $base_path ?>pages/about.php" class="elementor-sub-item">Our Story</a></li>
                        <li><a href="<?= $base_path ?>pages/customer-reviews.php" class="elementor-sub-item">Customer Reviews</a></li>
                        <li><a href="<?= $base_path ?>pages/retail-store.php" class="elementor-sub-item">Retail Store</a></li>
                        <li><a href="<?= $base_path ?>pages/faq.php" class="elementor-sub-item">FAQ</a></li>
                        <li><a href="<?= $base_path ?>pages/shipping.php" class="elementor-sub-item">Delivery &amp; Shipping</a></li>
                        <li><a href="<?= $base_path ?>pages/returns.php" class="elementor-sub-item">Returns &amp; Cancellations</a></li>
                        <li><a href="<?= $base_path ?>pages/privacy-policy.php" class="elementor-sub-item">Privacy Policy</a></li>
                        <li><a href="<?= $base_path ?>pages/terms.php" class="elementor-sub-item">Terms &amp; Conditions</a></li>
                    </ul>
                </li>
                <li class="menu-item">
                    <a href="<?= $base_path ?>blog/index.php" class="elementor-item">Editorial Journal</a>
                </li>
                <li class="menu-item">
                    <a href="<?= $base_path ?>pages/contact.php" class="elementor-item">Contact</a>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Logout Confirmation Modal -->
    <div id="logout-confirm-modal" class="auth-modal-backdrop" aria-hidden="true" style="display: none;">
        <div class="auth-modal-box" role="dialog" aria-modal="true" aria-labelledby="logout-modal-title">
            <div class="auth-modal-header">
                <h4 id="logout-modal-title" class="auth-modal-title">Confirm Logout</h4>
                <button type="button" class="auth-modal-close" id="logout-modal-close" aria-label="Close modal">&times;</button>
            </div>
            <div class="auth-modal-body">
                <p class="auth-modal-message">Are you sure you want to logout?</p>
            </div>
            <div class="auth-modal-footer">
                <button type="button" class="auth-modal-btn btn-cancel" id="logout-modal-cancel">Cancel</button>
                <a href="<?= $base_path ?>pages/logout.php" class="auth-modal-btn btn-confirm" id="logout-modal-confirm">Confirm</a>
            </div>
        </div>
    </div>

    <script>
    (function() {
        function initLogoutModal() {
            var modal = document.getElementById('logout-confirm-modal');
            var cancelBtn = document.getElementById('logout-modal-cancel');
            var closeBtn = document.getElementById('logout-modal-close');
            var triggers = document.querySelectorAll('.header-logout-trigger, .mobile-logout-trigger');
            if (!modal) return;
            function openModal(e) {
                if (e) e.preventDefault();
                modal.style.display = 'flex';
                modal.offsetHeight;
                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
            function closeModal(e) {
                if (e) e.preventDefault();
                modal.classList.remove('show');
                setTimeout(function() {
                    modal.style.display = 'none';
                    modal.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                }, 250);
            }
            triggers.forEach(function(btn) { btn.addEventListener('click', openModal); });
            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function(e) { if (e.target === modal) closeModal(e); });
            document.addEventListener('keydown', function(e) { if (e.key === 'Escape' && modal.classList.contains('show')) closeModal(e); });
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLogoutModal);
        } else {
            initLogoutModal();
        }
    })();
    </script>

    <div id="page" class="main-container">
        <div id="main-content">
