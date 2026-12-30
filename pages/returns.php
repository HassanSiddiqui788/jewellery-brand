<?php
/**
 * Page: Returns & Cancellations – JARWAYA JEWELS
 * Client Satisfaction & Exchange Policies
 */
require_once __DIR__ . '/../includes/config.php';
$base_path = '../';
$page_title = 'Returns & Cancellations – JARWAYA JEWELS';
$body_class = 'page page-returns';
$current_page = 'returns';

require_once __DIR__ . '/../includes/header.php';
?>

<main id="main-content" class="site-container-narrow">
    <header class="page-hero-banner">
        <h1 class="page-hero-title">Returns &amp; Cancellations</h1>
        <p class="page-hero-subtitle">Dedicated to ensuring complete delight with your JARWAYA JEWELS purchase.</p>
    </header>

    <article class="page-body-content">
        <h2>Inspection Period &amp; Exchanges</h2>
        <p>Each piece created by JARWAYA JEWELS is inspected for perfection prior to packaging. Upon receiving your order, we invite you to inspect your items within <strong>48 hours</strong> of receipt.</p>
        <p>If you encounter any transit damage, manufacturing flaw, or discrepancy with what you ordered, please contact our client concierge within 48 hours for immediate replacement or exchange.</p>
        
        <h2>Eligibility Conditions</h2>
        <p>To qualify for an exchange:</p>
        <ul>
            <li>The jewellery piece must remain unused, unworn, and in its pristine original condition.</li>
            <li>All original signature boxes, velvet pouches, authenticity cards, and security tags must remain intact.</li>
            <li>Proof of purchase (order confirmation number or receipt) is required.</li>
        </ul>

        <h2>Order Cancellation</h2>
        <p>Orders may be cancelled free of charge at any time prior to dispatch. Once an order has been dispatched with our courier partner, it cannot be cancelled mid-transit and must follow our standard exchange process upon delivery.</p>

        <h2>Concierge Assistance</h2>
        <p>To initiate an exchange or ask any questions, please contact our client care team at <a href="mailto:<?= e(defined('SITE_EMAIL') ? SITE_EMAIL : 'concierge@jarwayajewels.com') ?>" style="color: var(--color-navy); text-decoration: underline;"><?= e(defined('SITE_EMAIL') ? SITE_EMAIL : 'concierge@jarwayajewels.com') ?></a> or via WhatsApp at <strong><?= e(defined('SITE_PHONE') ? SITE_PHONE : '+92 318 0258106') ?></strong>.</p>
    </article>
</main>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
