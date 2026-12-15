<?php
/**
 * Admin Page: Customer Product Reviews & Ratings Moderation
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Reviews';
$page_subtitle = 'Moderate Genuine Customer Ratings & Comments';
$active_nav = 'reviews';

$reviews = [];
try {
    $pdo = admin_db_pdo();
    $reviews = $pdo->query(
        'SELECT r.id, r.product_id, r.reviewer_name, r.reviewer_email, r.rating, r.review_title, r.review_text, r.status, r.created_at,
                p.product_name, p.product_slug
         FROM product_reviews r
         LEFT JOIN products p ON p.id = r.product_id
         ORDER BY r.id DESC
         LIMIT 200'
    )->fetchAll(\PDO::FETCH_ASSOC);
} catch (\Throwable $e) {
    $reviews = [];
}

require_once __DIR__ . '/includes/header.php';
?>

<div id="reviewsAlertBox" class="admin-alert" style="display: none;"></div>
<input type="hidden" id="adminRevCsrfToken" value="<?= e_admin(\App\Services\AdminAuthService::csrfToken()) ?>" />

<div class="page-action-bar">
    <div class="toolbar-filters">
        <div class="search-input-wrap">
            <i class="fas fa-search" aria-hidden="true"></i>
            <input type="text" id="reviewSearch" class="search-input" placeholder="Search by product, reviewer, or comment..." />
        </div>
        <select id="reviewStatusFilter" class="filter-select" aria-label="Filter reviews by status">
            <option value="all">All Statuses</option>
            <option value="approved">Approved</option>
            <option value="pending">Pending</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>
    <span class="table-sub-text"><?= count($reviews) ?> genuine customer review(s)</span>
</div>

<section class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title">Customer Product Reviews</h2>
            <div class="admin-card-subtitle">Only customer-submitted ratings &amp; comments appear here for moderation</div>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Customer</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="reviewsTableBody">
                <?php foreach ($reviews as $rev):
                    $st = strtolower((string) $rev['status']);
                    $stClass = $st === 'approved' ? 'badge-success' : ($st === 'pending' ? 'badge-warning' : 'badge-danger');
                ?>
                <tr data-id="<?= (int) $rev['id'] ?>"
                    data-status="<?= e_admin($st) ?>"
                    data-search="<?= e_admin(strtolower(($rev['product_name'] ?? '') . ' ' . $rev['reviewer_name'] . ' ' . $rev['review_text'])) ?>">
                    <td>
                        <a href="../shop/product/view.php?slug=<?= e_admin(rawurlencode((string) $rev['product_slug'])) ?>" target="_blank" rel="noopener" class="table-primary-text" style="text-decoration:none;">
                            <?= e_admin((string) ($rev['product_name'] ?? ('Product #' . $rev['product_id']))) ?>
                        </a>
                    </td>
                    <td>
                        <span class="table-primary-text"><?= e_admin((string) $rev['reviewer_name']) ?></span>
                        <?php if (!empty($rev['reviewer_email'])): ?>
                            <span class="table-sub-text"><?= e_admin((string) $rev['reviewer_email']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="table-rating-pill"><i class="fas fa-star"></i> <?= (int) $rev['rating'] ?>/5</span>
                    </td>
                    <td style="max-width: 340px;">
                        <?php if (!empty($rev['review_title'])): ?>
                            <strong style="display:block; font-size:13px; color:var(--color-primary);"><?= e_admin((string) $rev['review_title']) ?></strong>
                        <?php endif; ?>
                        <span class="table-sub-text" style="white-space: normal;"><?= e_admin((string) $rev['review_text']) ?></span>
                    </td>
                    <td><?= e_admin(date('Y-m-d', strtotime((string) $rev['created_at']))) ?></td>
                    <td><span class="badge review-status-badge <?= $stClass ?>"><?= e_admin(ucfirst($st)) ?></span></td>
                    <td>
                        <div class="table-actions">
                            <button type="button" class="btn-icon btn-mod-review" data-action="approved" title="Approve Review" aria-label="Approve Review">
                                <i class="fas fa-check" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="btn-icon btn-mod-review" data-action="rejected" title="Reject Review" aria-label="Reject Review">
                                <i class="fas fa-ban" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="btn-icon delete btn-mod-review" data-action="delete" title="Delete Review" aria-label="Delete Review">
                                <i class="fas fa-trash-alt" aria-hidden="true"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="reviewsEmptyState" class="empty-state <?= empty($reviews) ? 'visible' : '' ?>">
        <div class="empty-state-icon"><i class="fas fa-star" aria-hidden="true"></i></div>
        <h3>No Customer Reviews Yet</h3>
        <p>Customer reviews submitted on storefront product pages will appear here automatically.</p>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
