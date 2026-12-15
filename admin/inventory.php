<?php
/**
 * Admin Page: Inventory & Stock Management + Movement History
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/../app/Services/InventoryService.php';

use App\Services\InventoryService;

$page_title = 'Inventory';
$page_subtitle = 'Stock Control, Availability Status & Movement History';
$active_nav = 'inventory';

$products = [];
$movements = [];
try {
    $pdo = admin_db_pdo();
    $rows = $pdo->query(
        'SELECT p.id, p.product_name AS name, p.sku, p.main_image, p.stock_quantity AS stock,
                p.low_stock_threshold, p.is_available, p.status, p.updated_stock_at,
                c.category_name AS category
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         ORDER BY p.is_available ASC, p.stock_quantity ASC, p.id DESC'
    )->fetchAll(\PDO::FETCH_ASSOC);

    foreach ($rows as $r) {
        $qty = max(0, (int) $r['stock']);
        $thr = max(0, (int) ($r['low_stock_threshold'] ?? 5));
        $isAvail = !isset($r['is_available']) || (int) $r['is_available'] === 1;
        $meta = InventoryService::resolveStatus($qty, $thr, $isAvail);

        $products[] = [
            'id'                  => (int) $r['id'],
            'sku'                 => (string) (!empty($r['sku']) ? $r['sku'] : ('JW-' . (int) $r['id'])),
            'name'                => (string) $r['name'],
            'category'            => (string) ($r['category'] ?? 'Jewellery'),
            'stock'               => $qty,
            'low_stock_threshold' => $thr,
            'is_available'        => $isAvail,
            'product_status'      => ucfirst(strtolower((string) ($r['status'] ?? 'active'))),
            'status_code'         => $meta['code'],
            'status_label'        => $meta['admin_label'],
            'badge_class'         => $meta['badge_class'],
            'updated_stock_at'    => (string) ($r['updated_stock_at'] ?? ''),
            'images'              => [!empty($r['main_image']) ? (string) $r['main_image'] : 'assets/icons/logo.png?v=4'],
        ];
    }

    $movements = InventoryService::getMovements($pdo, 150);
} catch (\Throwable $e) {
    $products = [];
    $movements = [];
}

$total_skus    = count($products);
$in_stock_cnt  = count(array_filter($products, fn($p) => $p['status_code'] === 'in_stock'));
$low_cnt       = count(array_filter($products, fn($p) => $p['status_code'] === 'low_stock'));
$out_cnt       = count(array_filter($products, fn($p) => $p['status_code'] === 'out_of_stock'));
$unavail_cnt   = count(array_filter($products, fn($p) => $p['status_code'] === 'unavailable'));

require_once __DIR__ . '/includes/header.php';
?>
<input type="hidden" id="adminInvCsrfToken" value="<?= e_admin(\App\Services\AdminAuthService::csrfToken()) ?>" />
<div id="inventoryAlertBox" class="admin-alert" style="display: none;"></div>

<!-- Stock Summary Strip -->
<section class="kpi-grid" style="grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));">
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Total SKUs</span>
            <span class="kpi-icon"><i class="fas fa-boxes"></i></span>
        </div>
        <div class="kpi-value" id="invKpiTotal"><?= $total_skus ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">In Stock</span>
            <span class="kpi-icon"><i class="fas fa-check-circle" style="color: var(--status-success);"></i></span>
        </div>
        <div class="kpi-value" id="invKpiInStock"><?= $in_stock_cnt ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Low Stock</span>
            <span class="kpi-icon"><i class="fas fa-exclamation-triangle" style="color: var(--status-warning);"></i></span>
        </div>
        <div class="kpi-value" id="invKpiLow"><?= $low_cnt ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Out of Stock</span>
            <span class="kpi-icon"><i class="fas fa-times-circle" style="color: var(--status-danger);"></i></span>
        </div>
        <div class="kpi-value" id="invKpiOut"><?= $out_cnt ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Unavailable</span>
            <span class="kpi-icon"><i class="fas fa-ban" style="color: var(--color-muted);"></i></span>
        </div>
        <div class="kpi-value" id="invKpiUnavailable"><?= $unavail_cnt ?></div>
    </div>
</section>

<!-- Filters -->
<div class="page-action-bar">
    <div id="inventoryFilters" class="filter-pills">
        <button type="button" class="filter-pill active" data-filter="all">All Pieces</button>
        <button type="button" class="filter-pill" data-filter="in_stock">In Stock</button>
        <button type="button" class="filter-pill" data-filter="low_stock">Low Stock</button>
        <button type="button" class="filter-pill" data-filter="out_of_stock">Out of Stock</button>
        <button type="button" class="filter-pill" data-filter="unavailable">Unavailable</button>
    </div>

    <div class="search-input-wrap" style="max-width: 300px;">
        <i class="fas fa-search" aria-hidden="true"></i>
        <input type="text" id="inventorySearch" class="search-input" placeholder="Filter by product name or SKU..." />
    </div>
</div>

<!-- Inventory Table -->
<section class="admin-card" style="margin-bottom: 28px;">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title">Stock Control &amp; Availability</h2>
            <div class="admin-card-subtitle">Adjust stock, configure low-stock thresholds, or toggle product availability</div>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Piece &amp; SKU</th>
                    <th>Category</th>
                    <th>Threshold</th>
                    <th>Status</th>
                    <th>Availability</th>
                    <th>Quantity Available</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="inventoryTableBody">
                <?php foreach ($products as $prod):
                    $qty = (int) $prod['stock'];
                    $thr = (int) $prod['low_stock_threshold'];
                    $isAvail = (bool) $prod['is_available'];
                ?>
                    <tr data-id="<?= (int) $prod['id'] ?>"
                        data-name="<?= e_admin($prod['name']) ?>"
                        data-sku="<?= e_admin($prod['sku']) ?>"
                        data-stock="<?= $qty ?>"
                        data-threshold="<?= $thr ?>"
                        data-available="<?= $isAvail ? '1' : '0' ?>"
                        data-status-code="<?= e_admin($prod['status_code']) ?>">
                        <td>
                            <div class="table-product-cell">
                                <img src="<?= e_admin(admin_asset_img($prod['images'][0] ?? '')) ?>" alt="<?= e_admin($prod['name']) ?>" class="table-thumb" />
                                <div>
                                    <span class="table-primary-text"><?= e_admin($prod['name']) ?></span>
                                    <span class="table-sub-text">SKU: <strong class="inv-sku-label"><?= e_admin($prod['sku']) ?></strong></span>
                                </div>
                            </div>
                        </td>
                        <td><?= e_admin($prod['category']) ?></td>
                        <td><span class="badge badge-neutral inv-threshold-label">&le; <?= $thr ?></span></td>
                        <td class="stock-status-cell"><span class="badge <?= e_admin($prod['badge_class']) ?>"><?= e_admin($prod['status_label']) ?></span></td>
                        <td class="stock-avail-cell">
                            <button type="button"
                                    class="badge badge-toggle-btn btn-toggle-availability <?= $isAvail ? 'badge-success' : 'badge-neutral' ?>"
                                    title="<?= $isAvail ? 'Click to mark Unavailable' : 'Click to Reactivate' ?>">
                                <?= $isAvail ? 'Available' : 'Unavailable' ?>
                            </button>
                        </td>
                        <td>
                            <div class="stock-stepper">
                                <button type="button" class="stock-step-btn qty-minus" aria-label="Decrease quantity"><i class="fas fa-minus"></i></button>
                                <input type="number" class="stock-qty-input" value="<?= $qty ?>" min="0" aria-label="Stock quantity" />
                                <button type="button" class="stock-step-btn qty-plus" aria-label="Increase quantity"><i class="fas fa-plus"></i></button>
                            </div>
                        </td>
                        <td>
                            <div class="table-actions">
                                <button type="button" class="btn btn-outline btn-sm btn-save-stock">Save</button>
                                <button type="button" class="btn-icon btn-open-adjust-modal" title="Adjust Stock / SKU / Threshold" aria-label="Adjust Stock">
                                    <i class="fas fa-sliders-h" aria-hidden="true"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="inventoryEmptyState" class="empty-state">
        <div class="empty-state-icon"><i class="fas fa-boxes" aria-hidden="true"></i></div>
        <h3>No Items Match Filter</h3>
        <p>No inventory items match the selected filter or search query.</p>
    </div>
</section>

<!-- Inventory Movement History -->
<section class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title">Inventory Movement History</h2>
            <div class="admin-card-subtitle">Audit log of all stock increases, reductions, sales deductions, and cancellation restorations</div>
        </div>
        <div class="search-input-wrap" style="max-width: 260px;">
            <i class="fas fa-search" aria-hidden="true"></i>
            <input type="text" id="movementSearch" class="search-input" placeholder="Filter history by product, reason..." />
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Prev Stock</th>
                    <th>New Stock</th>
                    <th>Change</th>
                    <th>Reason</th>
                    <th>Responsible</th>
                    <th>Date &amp; Time</th>
                </tr>
            </thead>
            <tbody id="movementsTableBody">
                <?php foreach ($movements as $mov):
                    $chg = (int) $mov['quantity_changed'];
                    $chgCls = $chg > 0 ? 'badge-success' : ($chg < 0 ? 'badge-danger' : 'badge-neutral');
                    $chgTxt = $chg > 0 ? '+' . $chg : (string) $chg;
                    $searchBlob = ($mov['product_name'] ?? '') . ' ' . ($mov['sku'] ?? '') . ' ' . ($mov['reason'] ?? '') . ' ' . ($mov['actor_name'] ?? '');
                ?>
                    <tr data-search="<?= e_admin($searchBlob) ?>">
                        <td>
                            <span class="table-primary-text"><?= e_admin($mov['product_name']) ?></span>
                            <span class="table-sub-text">SKU: <?= e_admin($mov['sku'] ?: ('JW-' . $mov['product_id'])) ?></span>
                        </td>
                        <td><?= (int) $mov['previous_stock'] ?></td>
                        <td><strong><?= (int) $mov['new_stock'] ?></strong></td>
                        <td><span class="badge <?= $chgCls ?>"><?= e_admin($chgTxt) ?></span></td>
                        <td><?= e_admin($mov['reason']) ?></td>
                        <td><?= e_admin($mov['actor_name']) ?></td>
                        <td><span class="table-sub-text"><?= e_admin($mov['created_at']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="movementsEmptyState" class="empty-state">
        <div class="empty-state-icon"><i class="fas fa-history" aria-hidden="true"></i></div>
        <h3>No Inventory Movements Yet</h3>
        <p>Stock adjustments, order deductions, and cancellation restorations will appear here automatically.</p>
    </div>
</section>

<!-- Detailed Stock Adjustment Modal -->
<div id="invAdjustModal" class="admin-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="invAdjustTitle" aria-hidden="true">
    <div class="admin-modal">
        <div class="admin-modal-header">
            <div>
                <h2 id="invAdjustTitle" class="admin-modal-title">Adjust Stock</h2>
                <div id="invAdjustSubtitle" class="table-sub-text">Product stock &amp; threshold settings</div>
            </div>
            <button type="button" class="modal-close-btn" data-close-modal="invAdjustModal" aria-label="Close">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <form id="invAdjustForm" class="admin-modal-body admin-form" novalidate>
            <input type="hidden" id="adjProductId" value="" />
            <div class="form-grid" style="margin-bottom: 14px;">
                <div class="form-group">
                    <label for="adjMode" class="form-label">Adjustment Type</label>
                    <select id="adjMode" class="form-control">
                        <option value="set">Set Exact Quantity</option>
                        <option value="increase">Increase Stock (+)</option>
                        <option value="decrease">Decrease Stock (-)</option>
                        <option value="settings">Update Threshold / SKU Only</option>
                    </select>
                </div>
                <div class="form-group" id="adjAmountGroup">
                    <label for="adjAmount" class="form-label">Quantity</label>
                    <input type="number" id="adjAmount" class="form-control" min="0" value="0" required />
                </div>
                <div class="form-group">
                    <label for="adjSku" class="form-label">SKU / Product Code</label>
                    <input type="text" id="adjSku" class="form-control" maxlength="64" required />
                </div>
                <div class="form-group">
                    <label for="adjThreshold" class="form-label">Low Stock Threshold</label>
                    <input type="number" id="adjThreshold" class="form-control" min="0" value="5" required />
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label for="adjAvailability" class="form-label">Storefront Availability</label>
                <select id="adjAvailability" class="form-control">
                    <option value="1">Available (Follow Stock Status)</option>
                    <option value="0">Unavailable (Manually Disabled)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="adjReason" class="form-label">Reason for Adjustment <span class="req">*</span></label>
                <input type="text" id="adjReason" class="form-control" maxlength="250" placeholder="e.g., New atelier batch received, physical audit count, damaged piece..." required />
            </div>

            <div class="admin-modal-footer" style="padding: 16px 0 0; border-top: 0;">
                <button type="button" class="btn btn-outline btn-sm" data-close-modal="invAdjustModal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-check-circle" aria-hidden="true"></i> Save Inventory Change
                </button>
            </div>
        </form>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
