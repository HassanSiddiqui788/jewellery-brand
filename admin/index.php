<?php
/**
 * Admin Page: Dashboard Overview
 */
require_once __DIR__ . '/includes/config.php';

require_once __DIR__ . '/../app/Services/OrderService.php';
require_once __DIR__ . '/../app/Services/InventoryService.php';

use App\Services\InventoryService;
use App\Services\OrderService;

$page_title = 'Dashboard';
$page_subtitle = 'Atelier Performance & Overview';
$active_nav = 'dashboard';

$products = [];
$orders = [];
$totalOrdersCount = 0;
$totalRevenue = 0.0;
$monthlyBuckets = [];

try {
    $pdo = admin_db_pdo();

    $prodRows = $pdo->query(
        "SELECT p.id, p.product_name AS name, p.price, p.discount_price, p.main_image, p.stock_quantity AS stock,
                p.is_featured, c.category_name AS category,
                COALESCE(oi.sold_qty, 0) AS sales
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         LEFT JOIN (
             SELECT product_id, SUM(quantity) AS sold_qty
             FROM order_items
             GROUP BY product_id
         ) oi ON oi.product_id = p.id
         ORDER BY p.is_featured DESC, oi.sold_qty DESC, p.id DESC"
    )->fetchAll(\PDO::FETCH_ASSOC);

    foreach ($prodRows as $pr) {
        $products[] = [
            'id'             => (int) $pr['id'],
            'sku'            => 'JW-' . (int) $pr['id'],
            'name'           => (string) $pr['name'],
            'category'       => (string) ($pr['category'] ?? 'Jewellery'),
            'price'          => (float) $pr['price'],
            'discount_price' => $pr['discount_price'] !== null ? (float) $pr['discount_price'] : null,
            'stock'          => (int) $pr['stock'],
            'sales'          => (int) $pr['sales'],
            'images'         => [!empty($pr['main_image']) ? (string) $pr['main_image'] : 'assets/icons/logo.png?v=4'],
        ];
    }

    $catCount = (int) $pdo->query("SELECT COUNT(*) FROM categories WHERE status = 'active'")->fetchColumn();
    $rawOrders = OrderService::getAllOrders();
    $totalOrdersCount = count($rawOrders);
    foreach ($rawOrders as $dbOrd) {
        $totalRevenue += (float) ($dbOrd['total_amount'] ?? 0);
        if (count($orders) < 5) {
            $orders[] = [
                'id'            => (string) $dbOrd['order_number'],
                'customer_name' => (string) $dbOrd['customer_name'],
                'date'          => date('Y-m-d', strtotime((string) $dbOrd['created_at'])),
                'total'         => (float) $dbOrd['total_amount'],
                'order_status'  => (string) $dbOrd['order_status'],
            ];
        }
    }

    // Build 12-month revenue series from actual `orders` table
    $monthRows = $pdo->query(
        "SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym, DATE_FORMAT(created_at, '%b') AS mlabel,
                COALESCE(SUM(total_amount), 0) AS rev, COUNT(*) AS cnt
         FROM orders
         WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
         GROUP BY ym, mlabel
         ORDER BY ym ASC"
    )->fetchAll(\PDO::FETCH_ASSOC);

    $monthMap = [];
    foreach ($monthRows as $mr) {
        $monthMap[$mr['ym']] = ['month' => $mr['mlabel'], 'revenue' => (float) $mr['rev'], 'orders' => (int) $mr['cnt']];
    }
    for ($i = 11; $i >= 0; $i--) {
        $ts = strtotime("-{$i} months");
        $ym = date('Y-m', $ts);
        $monthlyBuckets[] = $monthMap[$ym] ?? ['month' => date('M', $ts), 'revenue' => 0.0, 'orders' => 0];
    }
} catch (\Throwable $e) {
    $catCount = 0;
}

$monthly_sales = !empty($monthlyBuckets) ? $monthlyBuckets : [['month' => date('M'), 'revenue' => 0.0, 'orders' => 0]];

$stats = [
    [
        'id'     => 'products',
        'label'  => 'Catalog Products',
        'value'  => (string) count($products),
        'change' => ($catCount ?? 0) . ' active collections in DB',
        'icon'   => 'fas fa-gem',
        'href'   => 'products.php',
    ],
    [
        'id'     => 'orders',
        'label'  => 'Total Orders',
        'value'  => (string) $totalOrdersCount,
        'change' => 'Live MySQL orders',
        'icon'   => 'fas fa-shopping-bag',
        'href'   => 'orders.php',
    ],
    [
        'id'     => 'revenue',
        'label'  => 'Total Revenue',
        'value'  => admin_currency($totalRevenue),
        'change' => 'PKR gross order value',
        'icon'   => 'fas fa-coins',
        'href'   => 'orders.php',
    ],
    [
        'id'     => 'categories',
        'label'  => 'Categories',
        'value'  => (string) ($catCount ?? 0),
        'change' => 'Managed in Admin',
        'icon'   => 'fas fa-tags',
        'href'   => 'categories.php',
    ],
];

// Best Sellers / Highlighted DB Products (Top 4)
$best_sellers = array_slice($products, 0, 4);

$invAlerts = ['low_stock' => [], 'out_of_stock' => [], 'unavailable' => [], 'recent_movements' => []];
if (isset($pdo)) {
    $invAlerts = InventoryService::getDashboardAlerts($pdo, 8);
}
$low_stock = array_merge($invAlerts['out_of_stock'], $invAlerts['low_stock'], $invAlerts['unavailable']);
$recent_inventory_updates = $invAlerts['recent_movements'];

// Chart scaling calculations
$max_rev = max(array_column($monthly_sales, 'revenue')) ?: 1;
$sum_rev = array_sum(array_column($monthly_sales, 'revenue'));
$sum_ord = array_sum(array_column($monthly_sales, 'orders'));
$peakMonthLabel = 'Current';
foreach ($monthly_sales as $ms) {
    if ($ms['revenue'] === $max_rev && $max_rev > 0) {
        $peakMonthLabel = $ms['month'];
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. KPI Summary Cards -->
<section class="kpi-grid" aria-label="Key Performance Metrics">
    <?php foreach ($stats as $stat): ?>
        <a href="<?= e_admin($stat['href']) ?>" class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label"><?= e_admin($stat['label']) ?></span>
                <span class="kpi-icon"><i class="<?= e_admin($stat['icon']) ?>" aria-hidden="true"></i></span>
            </div>
            <div class="kpi-value"><?= e_admin($stat['value']) ?></div>
            <div class="kpi-trend">
                <i class="fas fa-chart-line" aria-hidden="true"></i>
                <span><?= e_admin($stat['change']) ?></span>
            </div>
        </a>
    <?php endforeach; ?>
</section>

<!-- 2. Monthly Sales Chart + Best Selling Products -->
<section class="dashboard-grid-main">
    <!-- Monthly Sales Chart -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2 class="admin-card-title">Monthly Sales Revenue</h2>
                <div class="admin-card-subtitle">Revenue and order volume across recent months</div>
            </div>
            <div class="chart-header-controls" role="group" aria-label="Chart Timeframe">
                <button type="button" class="chart-range-btn" data-months="6">6 Months</button>
                <button type="button" class="chart-range-btn active" data-months="12">12 Months</button>
            </div>
        </div>
        <div class="admin-card-body">
            <div class="sales-chart-wrapper">
                <div class="sales-bars-grid">
                    <?php foreach ($monthly_sales as $m):
                        $height_pct = max(8, round(($m['revenue'] / $max_rev) * 100));
                        $is_peak = ($m['revenue'] === $max_rev);
                    ?>
                        <div class="sales-bar-col <?= $is_peak ? 'peak' : '' ?>"
                             data-revenue="<?= e_admin($m['revenue']) ?>"
                             data-orders="<?= e_admin($m['orders']) ?>">
                            <div class="sales-bar-track">
                                <div class="sales-bar-fill" style="height: <?= $height_pct ?>%;">
                                    <div class="sales-bar-tooltip">
                                        <strong><?= admin_currency($m['revenue']) ?></strong>
                                        <?= (int)$m['orders'] ?> orders
                                    </div>
                                </div>
                            </div>
                            <span class="sales-bar-label"><?= e_admin($m['month']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="chart-summary-strip">
                    <span>Period Revenue: <strong id="chartTotalRevenue"><?= admin_currency($sum_rev) ?></strong></span>
                    <span>Completed Volume: <strong id="chartTotalOrders"><?= (int)$sum_ord ?> orders</strong></span>
                    <span>Peak Month: <strong><?= e_admin($peakMonthLabel) ?> (<?= admin_currency($max_rev) ?>)</strong></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Best Selling Products -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2 class="admin-card-title">Best Selling Pieces</h2>
                <div class="admin-card-subtitle">Most requested collections</div>
            </div>
            <a href="products.php" class="card-link-action">All Products <i class="fas fa-chevron-right"></i></a>
        </div>
        <div class="admin-card-body">
            <div class="mini-list">
                <?php foreach ($best_sellers as $item):
                    $unit_price = $item['discount_price'] ?? $item['price'];
                ?>
                    <a href="products.php" class="mini-item">
                        <img src="<?= e_admin(admin_asset_img($item['images'][0] ?? '')) ?>"
                             alt="<?= e_admin($item['name']) ?>" class="mini-thumb" />
                        <div class="mini-info">
                            <div class="mini-title"><?= e_admin($item['name']) ?></div>
                            <div class="mini-meta"><?= e_admin($item['category']) ?> &bull; <?= (int)$item['sales'] ?> sold</div>
                        </div>
                        <div class="mini-right">
                            <div class="mini-value"><?= admin_currency($unit_price) ?></div>
                            <div class="mini-meta"><?= (int)$item['stock'] ?> left</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 3. Recent Orders + Low Stock Alerts -->
<section class="dashboard-grid-bottom">
    <!-- Recent Orders -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2 class="admin-card-title">Recent Orders</h2>
                <div class="admin-card-subtitle">Latest boutique purchases</div>
            </div>
            <a href="orders.php" class="card-link-action">View All Orders <i class="fas fa-chevron-right"></i></a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $ord):
                        $badge_cls = 'badge-warning';
                        if ($ord['order_status'] === 'Delivered') $badge_cls = 'badge-success';
                        elseif ($ord['order_status'] === 'Shipped') $badge_cls = 'badge-info';
                        elseif ($ord['order_status'] === 'Cancelled') $badge_cls = 'badge-danger';
                    ?>
                        <tr>
                            <td><a href="orders.php" style="font-weight: 600; color: var(--color-primary);"><?= e_admin($ord['id']) ?></a></td>
                            <td><?= e_admin($ord['customer_name']) ?></td>
                            <td><span class="table-sub-text"><?= e_admin($ord['date']) ?></span></td>
                            <td><strong><?= admin_currency($ord['total']) ?></strong></td>
                            <td><span class="badge <?= $badge_cls ?>"><?= e_admin($ord['order_status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Inventory Notifications & Recent Stock Activity -->
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2 class="admin-card-title">Inventory Alerts &amp; Stock Updates</h2>
                <div class="admin-card-subtitle">
                    <?= count($invAlerts['low_stock']) ?> low stock &bull;
                    <?= count($invAlerts['out_of_stock']) ?> out of stock &bull;
                    <?= count($invAlerts['unavailable']) ?> unavailable
                </div>
            </div>
            <a href="inventory.php" class="card-link-action">Manage Stock <i class="fas fa-chevron-right"></i></a>
        </div>
        <div class="admin-card-body">
            <?php if (empty($low_stock)): ?>
                <div class="empty-state visible" style="padding: 18px 16px;">
                    <div class="empty-state-icon"><i class="fas fa-check-circle"></i></div>
                    <h3>Stock Levels Healthy</h3>
                    <p>No low-stock, out-of-stock, or unavailable alerts right now.</p>
                </div>
            <?php else: ?>
                <div class="mini-list">
                    <?php foreach (array_slice($low_stock, 0, 5) as $ls):
                        $sm = $ls['status_meta'];
                    ?>
                        <div class="mini-item">
                            <img src="<?= e_admin(admin_asset_img($ls['image'] ?? '')) ?>"
                                 alt="<?= e_admin($ls['name']) ?>" class="mini-thumb" />
                            <div class="mini-info">
                                <div class="mini-title"><?= e_admin($ls['name']) ?></div>
                                <div class="mini-meta"><?= e_admin($ls['category']) ?> &bull; SKU: <?= e_admin($ls['sku']) ?> (Threshold &le; <?= (int) $ls['low_stock_threshold'] ?>)</div>
                            </div>
                            <div class="mini-right">
                                <span class="badge <?= e_admin($sm['badge_class']) ?>">
                                    <?= e_admin($sm['admin_label']) ?> (<?= (int) $ls['stock'] ?>)
                                </span>
                                <div style="margin-top: 5px;">
                                    <a href="inventory.php" style="font-size: 11px; font-weight: 600; color: var(--color-accent);">Adjust &rarr;</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($recent_inventory_updates)): ?>
                <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--color-border);">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                        <strong style="font-size: 12px; text-transform:uppercase; letter-spacing:1px; color:var(--color-primary);">Recently Updated Inventory</strong>
                        <a href="inventory.php#movementsTableBody" style="font-size: 11px; color: var(--color-accent); font-weight:600;">Full History &rarr;</a>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        <?php foreach (array_slice($recent_inventory_updates, 0, 4) as $rm):
                            $dChg = (int) $rm['quantity_changed'];
                            $dCls = $dChg > 0 ? 'badge-success' : ($dChg < 0 ? 'badge-danger' : 'badge-neutral');
                            $dTxt = $dChg > 0 ? '+' . $dChg : (string) $dChg;
                        ?>
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; font-size:12px;">
                                <div style="min-width:0;">
                                    <span style="font-weight:600; color:var(--color-primary); display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= e_admin($rm['product_name']) ?></span>
                                    <span class="table-sub-text"><?= e_admin($rm['reason']) ?> &bull; <?= e_admin($rm['actor_name']) ?></span>
                                </div>
                                <div style="flex-shrink:0; text-align:right;">
                                    <span class="badge <?= $dCls ?>"><?= e_admin($dTxt) ?> &rarr; <?= (int) $rm['new_stock'] ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>

