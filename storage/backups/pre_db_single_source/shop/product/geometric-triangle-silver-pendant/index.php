<?php
/**
 * Page: Geometric Pave Triangle Silver Pendant Set – JARWAYA JEWELS
 */
require_once __DIR__ . '/../../../includes/config.php';
$base_path = '../../../';
$fallback_slug = 'geometric-triangle-silver-pendant';
$fallback_name = 'Geometric Pave Triangle Silver Pendant Set';
$fallback_category_name = 'Necklaces';
$fallback_category_slug = 'necklaces';
$fallback_price = 1500;
$fallback_description = 'Modern silver-tone open-triangle pendant necklace and matching drop earrings encrusted with micro-pave crystals for crisp evening glamour.';
$product_details_html = 'Finish: Bright Silver Tone with Crystal Pave Detailing<br />Includes: Pendant Necklace &amp; Matching Earrings<br />Style: Architectural Evening Set';
$db_product = get_catalog_product_by_slug($fallback_slug);
$page_title = ($db_product ? $db_product->name : $fallback_name) . ' – JARWAYA JEWELS';
$body_class = 'wp-singular product-template-default single single-product wp-custom-logo wp-embed-responsive wp-theme-bijoux theme-bijoux woocommerce woocommerce-page woocommerce-no-js full header-layout-logo-menu no-page-header no-middle-header responsive-layout has-post-thumbnail single-post-one-column elementor-active elementor-pro-active vamtam-wc-cart-empty wc-product-gallery-zoom-active wc-product-gallery-slider-active layout-full elementor-default elementor-template-full-width elementor-kit-4 elementor-page-5024';
$current_page = 'collections';
$page_css = 'post-5024.css';
require_once __DIR__ . '/../../../includes/header.php';
include __DIR__ . '/../../../includes/components/product-detail-elementor.php';
include __DIR__ . '/../../../includes/footer.php';
