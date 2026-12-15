<?php
/**
 * Admin Page: Product Management
 * Full Dynamic Catalog CRUD, Multi-Image Gallery Management, Featured Toggle, and Ratings View
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/../app/Services/InventoryService.php';

use App\Services\InventoryService;

$page_title = 'Products';
$page_subtitle = 'Manage Jewellery Catalog, Multi-Image Galleries & Pricing';
$active_nav = 'products';

$dbProducts = [];
$categories = [];

try {
    $pdo = admin_db_pdo();

    // Load all categories dynamically with live product counts
    $catRows = $pdo->query(
        'SELECT id, category_name AS name, category_slug AS slug, category_image AS image, description, status
         FROM categories
         ORDER BY id ASC'
    )->fetchAll(\PDO::FETCH_ASSOC);
    foreach ($catRows as $cr) {
        $categories[] = [
            'id'     => (int) $cr['id'],
            'name'   => (string) $cr['name'],
            'slug'   => (string) $cr['slug'],
            'status' => ucfirst((string) $cr['status']),
        ];
    }

    // Load all product images grouped by product_id
    $imgsByProd = [];
    $imgRows = $pdo->query('SELECT product_id, image_path, is_main FROM product_images ORDER BY is_main DESC, sort_order ASC, id ASC')->fetchAll(\PDO::FETCH_ASSOC);
    foreach ($imgRows as $ir) {
        $pid = (int) $ir['product_id'];
        $imgsByProd[$pid][] = (string) $ir['image_path'];
    }

    // Load ALL products (active + inactive) with category, featured flag & review stats
    $prodRows = $pdo->query(
        "SELECT
            p.id,
            p.category_id,
            p.product_name,
            p.product_slug,
            p.sku,
            p.description,
            p.price,
            p.discount_price,
            p.main_image,
            p.stock_quantity,
            p.low_stock_threshold,
            p.status,
            p.is_available,
            p.is_featured,
            c.category_name,
            COALESCE(rev.rating_avg, 0) AS rating_avg,
            COALESCE(rev.review_count, 0) AS review_count
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         LEFT JOIN (
             SELECT product_id, ROUND(AVG(rating), 1) AS rating_avg, COUNT(*) AS review_count
             FROM product_reviews
             WHERE status = 'approved'
             GROUP BY product_id
         ) rev ON rev.product_id = p.id
         ORDER BY p.id DESC"
    )->fetchAll(\PDO::FETCH_ASSOC);

    foreach ($prodRows as $p) {
        $pid = (int) $p['id'];
        $gallery = $imgsByProd[$pid] ?? [];
        $mainPath = (string) ($p['main_image'] ?? '');
        if ($mainPath !== '' && !in_array($mainPath, $gallery, true)) {
            array_unshift($gallery, $mainPath);
        }
        if (empty($gallery)) {
            $gallery = ['assets/icons/logo.png?v=4'];
        }

        $stockQty = max(0, (int) $p['stock_quantity']);
        $thrQty = max(0, (int) ($p['low_stock_threshold'] ?? 5));
        $isAvail = !isset($p['is_available']) || (int) $p['is_available'] === 1;
        $skuCode = !empty($p['sku']) ? (string) $p['sku'] : ('JW-' . $pid);
        $stockMeta = InventoryService::resolveStatus($stockQty, $thrQty, $isAvail);

        $dbProducts[] = [
            'id'                  => $pid,
            'sku'                 => $skuCode,
            'slug'                => (string) $p['product_slug'],
            'name'                => (string) $p['product_name'],
            'description'         => (string) ($p['description'] ?? ''),
            'category'            => (string) ($p['category_name'] ?? 'Jewellery'),
            'category_id'         => (int) $p['category_id'],
            'price'               => (float) $p['price'],
            'discount_price'      => $p['discount_price'] !== null ? (float) $p['discount_price'] : null,
            'stock'               => $stockQty,
            'low_stock_threshold' => $thrQty,
            'is_available'        => $isAvail,
            'stock_status'        => $stockMeta,
            'status'              => ucfirst(strtolower((string) $p['status'])),
            'is_featured'    => !empty($p['is_featured']),
            'rating_avg'     => round((float) $p['rating_avg'], 1),
            'review_count'   => (int) $p['review_count'],
            'images'         => $gallery,
            'url'            => '../shop/product/view.php?slug=' . rawurlencode((string) $p['product_slug']),
        ];
    }
} catch (\Throwable $e) {
    // Database query failed
}
$products = $dbProducts;

require_once __DIR__ . '/includes/header.php';
?>

<div id="productsAlertBox" class="admin-alert" style="display: none;"></div>

<!-- Action Toolbar -->
<div class="page-action-bar">
    <div class="toolbar-filters">
        <div class="search-input-wrap">
            <i class="fas fa-search" aria-hidden="true"></i>
            <input type="text" id="productSearch" class="search-input" placeholder="Search jewellery by name or SKU..." />
        </div>

        <select id="productCategoryFilter" class="filter-select" aria-label="Filter by Category">
            <option value="all">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= e_admin($cat['name']) ?>"><?= e_admin($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <select id="productStatusFilter" class="filter-select" aria-label="Filter by Status">
            <option value="all">All Statuses</option>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>
    </div>

    <button type="button" id="openAddProductBtn" class="btn btn-primary">
        <i class="fas fa-plus" aria-hidden="true"></i> Add New Product
    </button>
</div>

<!-- Add / Edit Product Form Panel -->
<section id="productFormPanel" class="admin-card admin-form-panel" aria-labelledby="productFormTitle">
    <div class="admin-card-header">
        <div>
            <h2 id="productFormTitle" class="admin-card-title">Add New Jewellery Product</h2>
            <div class="admin-card-subtitle">All saved changes, images, and pricing reflect immediately across your storefront</div>
        </div>
        <button type="button" id="cancelProductFormBtn" class="btn btn-outline btn-sm">
            <i class="fas fa-times" aria-hidden="true"></i> Close
        </button>
    </div>

    <form id="productForm" class="admin-card-body admin-form" novalidate>
        <input type="hidden" id="editingProductId" value="" />
        <input type="hidden" id="adminCsrfToken" name="_token" value="<?= e_admin(\App\Services\AdminAuthService::csrfToken()) ?>" />

        <div class="form-grid">
            <div class="form-group">
                <label for="prodName" class="form-label">Product Name <span class="req">*</span></label>
                <input type="text" id="prodName" class="form-control" placeholder="e.g., Emerald Geometric Gold Studs" required />
                <span class="form-help">Give this piece a clear, memorable title for customers.</span>
            </div>

            <div class="form-group">
                <label for="prodCategory" class="form-label">Category <span class="req">*</span></label>
                <select id="prodCategory" class="form-control" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e_admin($cat['name']) ?>"><?= e_admin($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="form-help">Need another category like Studs? Add it in Categories.</span>
            </div>

            <div class="form-group">
                <label for="prodPrice" class="form-label">Price (PKR Rs.) <span class="req">*</span></label>
                <input type="number" id="prodPrice" class="form-control" step="1" min="1" placeholder="e.g., 1500" required />
            </div>

            <div class="form-group">
                <label for="prodDiscountPrice" class="form-label">Discount Price (PKR Rs.)</label>
                <input type="number" id="prodDiscountPrice" class="form-control" step="1" min="0" placeholder="Optional sale price (e.g., 1250)" />
                <span class="form-help">Optional: Must be lower than the regular price.</span>
            </div>

            <div class="form-group">
                <label for="prodSku" class="form-label">SKU / Product Code</label>
                <input type="text" id="prodSku" class="form-control" maxlength="64" placeholder="Auto-generated if left blank (e.g. JW-RING-01)" />
            </div>

            <div class="form-group">
                <label for="prodStock" class="form-label">Stock Quantity <span class="req">*</span></label>
                <input type="number" id="prodStock" class="form-control" min="0" value="15" required />
            </div>

            <div class="form-group">
                <label for="prodThreshold" class="form-label">Low Stock Threshold</label>
                <input type="number" id="prodThreshold" class="form-control" min="0" value="5" />
            </div>

            <div class="form-group">
                <label for="prodAvailability" class="form-label">Storefront Availability</label>
                <select id="prodAvailability" class="form-control">
                    <option value="1">Available (Follow Stock Count)</option>
                    <option value="0">Unavailable (Manually Disabled)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="prodStatus" class="form-label">Product Status</label>
                <select id="prodStatus" class="form-control">
                    <option value="Active">Active (Visible on Website)</option>
                    <option value="Inactive">Inactive (Hidden Draft)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="prodFeatured" class="form-label">Featured Product</label>
                <select id="prodFeatured" class="form-control">
                    <option value="0">No (Standard Catalog Item)</option>
                    <option value="1">Yes (Show in Featured Creations)</option>
                </select>
                <span class="form-help">Featured items appear first in Featured Creations on the homepage.</span>
            </div>

            <div class="form-group full">
                <label for="prodDescription" class="form-label">Product Description</label>
                <textarea id="prodDescription" class="form-control" rows="4" placeholder="Describe craftsmanship, steel/metal finish, dimensions, and care notes..."></textarea>
            </div>

            <div class="form-group full">
                <label class="form-label">Product Images (Main + Additional Gallery Photos)</label>
                <input type="file" id="prodImagesInput" accept="image/jpeg,image/png,image/webp" multiple class="sr-only" />
                <div class="upload-dropzone" data-dropzone="prodImagesInput" data-preview="productImagePreviews" data-multiple="true">
                    <i class="fas fa-cloud-upload-alt" aria-hidden="true"></i>
                    <div class="upload-dropzone-title">Click to choose photos or drag &amp; drop here (Multiple Supported)</div>
                    <div class="upload-dropzone-sub">Select JPG, PNG, or WebP images (max 8 MB each). Click "Set Main" on any thumbnail to choose the primary storefront image, or "&times;" to remove.</div>
                </div>
                <div id="productImagePreviews" class="upload-previews"></div>
            </div>
        </div>

        <div class="form-footer-actions">
            <button type="button" class="btn btn-outline" onclick="document.getElementById('productFormPanel').classList.remove('active');">Cancel</button>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check-circle" aria-hidden="true"></i> Save Product
            </button>
        </div>
    </form>
</section>

<!-- Products Catalog Table -->
<section class="admin-card">
    <div class="admin-card-header">
        <div>
            <h2 class="admin-card-title">All Jewellery Pieces</h2>
            <div class="admin-card-subtitle">Create, edit, feature, activate/deactivate, or delete live database products</div>
        </div>
        <span class="table-sub-text" id="productsCountLabel"><?= count($products) ?> live products in database</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Featured</th>
                    <th>Status</th>
                    <th>Rating</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="productsTableBody">
                <?php foreach ($products as $prod):
                    $thumb = admin_asset_img($prod['images'][0] ?? '');
                    $stock = (int)$prod['stock'];
                    $sMeta = $prod['stock_status'];
                    $stock_cls = $sMeta['badge_class'];
                    $stock_lbl = $sMeta['admin_label'] . ' (' . $stock . ')';
                    $status_cls = ($prod['status'] === 'Active') ? 'badge-success' : 'badge-neutral';
                    $isFeat = !empty($prod['is_featured']);
                ?>
                    <tr data-id="<?= (int)$prod['id'] ?>"
                        data-sku="<?= e_admin($prod['sku']) ?>"
                        data-name="<?= e_admin($prod['name']) ?>"
                        data-category="<?= e_admin($prod['category']) ?>"
                        data-status="<?= e_admin($prod['status']) ?>"
                        data-product="<?= e_admin(json_encode($prod)) ?>">
                        <td>
                            <div class="table-product-cell">
                                <img src="<?= e_admin($thumb) ?>" alt="<?= e_admin($prod['name']) ?>" class="table-thumb" />
                                <div>
                                    <span class="table-primary-text"><?= e_admin($prod['name']) ?></span>
                                    <span class="table-sub-text">SKU: <?= e_admin($prod['sku']) ?> &bull; <?= count($prod['images']) ?> photo(s)</span>
                                </div>
                            </div>
                        </td>
                        <td><?= e_admin($prod['category']) ?></td>
                        <td>
                            <?php if (!empty($prod['discount_price'])): ?>
                                <span class="price-sale"><?= admin_currency($prod['discount_price']) ?></span>
                                <span class="price-strike"><?= admin_currency($prod['price']) ?></span>
                            <?php else: ?>
                                <span class="price-current"><?= admin_currency($prod['price']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge <?= $stock_cls ?>"><?= e_admin($stock_lbl) ?></span></td>
                        <td>
                            <button type="button" class="badge badge-toggle-btn btn-toggle-featured <?= $isFeat ? 'badge-featured' : 'badge-neutral' ?>" title="Click to toggle Featured">
                                <?= $isFeat ? 'Featured' : 'Standard' ?>
                            </button>
                        </td>
                        <td>
                            <button type="button" class="badge badge-toggle-btn btn-toggle-status <?= $status_cls ?>" title="Click to toggle Active / Inactive">
                                <?= e_admin($prod['status']) ?>
                            </button>
                        </td>
                        <td>
                            <?php if ($prod['review_count'] > 0): ?>
                                <span class="table-rating-pill"><i class="fas fa-star"></i> <?= number_format($prod['rating_avg'], 1) ?> (<?= (int)$prod['review_count'] ?>)</span>
                            <?php else: ?>
                                <span class="table-sub-text">No reviews</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="<?= e_admin($prod['url']) ?>" target="_blank" rel="noopener" class="btn-icon" title="View on Storefront" aria-label="View on Storefront">
                                    <i class="fas fa-external-link-alt" aria-hidden="true"></i>
                                </a>
                                <button type="button" class="btn-icon btn-edit-product" title="Edit Product" aria-label="Edit Product">
                                    <i class="fas fa-edit" aria-hidden="true"></i>
                                </button>
                                <button type="button" class="btn-icon delete btn-delete-product" title="Delete Product" aria-label="Delete Product">
                                    <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Meaningful Empty State -->
    <div id="productsEmptyState" class="empty-state">
        <div class="empty-state-icon"><i class="fas fa-gem" aria-hidden="true"></i></div>
        <h3>No Jewellery Pieces Found</h3>
        <p>No products match your current search or filter criteria. Reset filters or add a new piece to your collection.</p>
        <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
            <button type="button" id="resetProductFiltersBtn" class="btn btn-outline btn-sm">Reset Filters</button>
            <button type="button" id="emptyAddProductBtn" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add First Product</button>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
