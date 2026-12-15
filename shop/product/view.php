<?php
/**
 * Dynamic Product Detail Route Fallback – JARWAYA JEWELS
 */
require_once __DIR__ . '/../../includes/config.php';
$base_path = '../../';
$req_slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$db_product = $req_slug !== '' ? get_catalog_product_by_slug($req_slug) : null;

if (!$db_product) {
    header('Location: ' . $base_path . 'shop/index.php');
    exit;
}

$page_title = $db_product->name . ' – JARWAYA JEWELS';
$body_class = 'wp-singular product-template-default single single-product wp-custom-logo wp-embed-responsive wp-theme-bijoux theme-bijoux woocommerce woocommerce-page woocommerce-no-js full header-layout-logo-menu no-page-header no-middle-header responsive-layout has-post-thumbnail single-post-one-column elementor-active elementor-pro-active vamtam-wc-cart-empty wc-product-gallery-zoom-active wc-product-gallery-slider-active layout-full elementor-default elementor-template-full-width elementor-kit-4 elementor-page-5024';
$current_page = 'collections';
$page_css = 'post-5024.css';
require_once __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/components/product-detail-elementor.php';
include __DIR__ . '/../../includes/footer.php';
