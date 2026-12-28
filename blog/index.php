<?php
/**
 * Page: Editorial Journal – JARWAYA JEWELS
 * Magazine-style blog listing with category filtering, search, and pagination.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/posts-data.php';

$base_path = '../';
$page_title = 'Editorial Journal – JARWAYA JEWELS';
$body_class = 'page page-journal page-home-luxury page-luxury-sub';
$current_page = 'journal';
$page_css = ['home-luxury.css?v=6', 'pages-luxury.css?v=1'];
$page_scripts = ['home-luxury.js?v=1'];

$allPosts = get_journal_articles();
$categories = array_values(array_unique(array_map(static fn($p) => (string) $p['category'], $allPosts)));

$selectedCategory = trim((string) ($_GET['category'] ?? ''));
$searchQuery = trim((string) ($_GET['q'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));

$filtered = array_values(array_filter($allPosts, static function (array $post) use ($selectedCategory, $searchQuery): bool {
    if ($selectedCategory !== '' && strcasecmp($post['category'], $selectedCategory) !== 0) {
        return false;
    }
    if ($searchQuery !== '') {
        $haystack = strtolower($post['title'] . ' ' . $post['excerpt'] . ' ' . $post['category']);
        if (!str_contains($haystack, strtolower($searchQuery))) {
            return false;
        }
    }
    return true;
}));

$featuredPost = ($selectedCategory === '' && $searchQuery === '' && $page === 1 && !empty($filtered))
    ? $filtered[0]
    : null;
$gridSource = $featuredPost ? array_slice($filtered, 1) : $filtered;

$perPage = 3;
$totalItems = count($gridSource);
$totalPages = max(1, (int) ceil($totalItems / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$pagedPosts = array_slice($gridSource, $offset, $perPage);

require_once __DIR__ . '/../includes/header.php';
?>

<main id="main-content" class="site-main">
    <!-- Hero -->
    <section class="lp-hero" aria-label="Editorial Journal Header">
        <div class="lp-hero-bg" style="background-image: url('<?= $base_path ?>assets/images/home-luxury/hero-western-ethnic.jpg');" aria-hidden="true"></div>
        <div class="lp-hero-scrim" aria-hidden="true"></div>
        <div class="lp-container">
            <div class="lp-hero-inner hl-reveal">
                <span class="lp-eyebrow">The Jarwaya Journal</span>
                <h1 class="lp-hero-title">Notes on Craft, Styling &amp; Form</h1>
                <p class="lp-hero-sub">Essays, styling reflections, and atelier perspectives celebrating understated luxury and timeless jewellery.</p>
            </div>
        </div>
    </section>

    <!-- Category Filters & Search Bar -->
    <section class="lp-blog-controls" aria-label="Journal Filters">
        <div class="lp-container">
            <div class="lp-blog-bar">
                <div class="lp-blog-cats">
                    <a href="<?= $base_path ?>blog/index.php" class="lp-pill <?= $selectedCategory === '' ? 'active' : '' ?>">All Stories</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="<?= $base_path ?>blog/index.php?category=<?= urlencode($cat) ?><?= $searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '' ?>"
                           class="lp-pill <?= strcasecmp($selectedCategory, $cat) === 0 ? 'active' : '' ?>">
                            <?= e($cat) ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <form action="<?= $base_path ?>blog/index.php" method="get" class="lp-blog-search" role="search">
                    <?php if ($selectedCategory !== ''): ?>
                        <input type="hidden" name="category" value="<?= e($selectedCategory) ?>">
                    <?php endif; ?>
                    <input type="search" name="q" value="<?= e($searchQuery) ?>" placeholder="Search articles..." aria-label="Search journal articles">
                    <button type="submit" aria-label="Search journal"><i class="fas fa-search" aria-hidden="true"></i></button>
                </form>
            </div>
        </div>
    </section>

    <!-- Featured Lead Article -->
    <?php if ($featuredPost): ?>
    <section class="lp-featured-article-band" aria-label="Featured Article">
        <div class="lp-container">
            <article class="lp-featured-article hl-reveal">
                <div class="lp-featured-article-media">
                    <a href="<?= $base_path ?>blog/posts/<?= e($featuredPost['slug']) ?>/index.php">
                        <img src="<?= $base_path . e($featuredPost['image']) ?>" alt="<?= e($featuredPost['title']) ?>" loading="lazy">
                    </a>
                </div>
                <div class="lp-featured-article-body">
                    <span class="lp-article-meta">Featured &bull; <?= e($featuredPost['category']) ?> &bull; <?= e($featuredPost['date']) ?></span>
                    <h2><?= e($featuredPost['title']) ?></h2>
                    <p><?= e($featuredPost['excerpt']) ?></p>
                    <div>
                        <a href="<?= $base_path ?>blog/posts/<?= e($featuredPost['slug']) ?>/index.php" class="hl-btn-champagne">Read Editorial &rarr;</a>
                    </div>
                </div>
            </article>
        </div>
    </section>
    <?php endif; ?>

    <!-- Article Grid -->
    <section class="lp-blog-grid-band" style="<?= !$featuredPost ? 'padding-top: 56px;' : '' ?>" aria-label="Journal Articles">
        <div class="lp-container">
            <?php if (!empty($pagedPosts)): ?>
                <div class="lp-blog-grid">
                    <?php foreach ($pagedPosts as $post): ?>
                        <?php $postUrl = $base_path . 'blog/posts/' . $post['slug'] . '/index.php'; ?>
                        <article class="lp-blog-card hl-reveal">
                            <a href="<?= e($postUrl) ?>" class="lp-blog-thumb" aria-label="<?= e($post['title']) ?>">
                                <img src="<?= $base_path . e($post['image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy">
                            </a>
                            <div class="lp-blog-card-body">
                                <div>
                                    <span class="lp-article-meta" style="color: var(--hl-navy-900);"><?= e($post['category']) ?> &bull; <?= e($post['date']) ?></span>
                                    <h2 class="lp-blog-card-title">
                                        <a href="<?= e($postUrl) ?>"><?= e($post['title']) ?></a>
                                    </h2>
                                    <p class="lp-blog-card-excerpt"><?= e($post['excerpt']) ?></p>
                                </div>
                                <a href="<?= e($postUrl) ?>" class="hl-inline-link" style="color: var(--hl-espresso-900) !important; border-bottom-color: rgba(27,17,12,0.3);">Read Article &rarr;</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                    <nav class="lp-pagination" aria-label="Journal Pagination">
                        <?php for ($p = 1; $p <= $totalPages; $p++):
                            $params = [];
                            if ($selectedCategory !== '') $params['category'] = $selectedCategory;
                            if ($searchQuery !== '') $params['q'] = $searchQuery;
                            $params['page'] = $p;
                            $href = $base_path . 'blog/index.php?' . http_build_query($params);
                        ?>
                            <a href="<?= e($href) ?>" class="lp-page-num <?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
                        <?php endfor; ?>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 64px 20px;">
                    <h2 style="font-family: var(--hl-font-serif); color: var(--hl-ink-dark);">No matching stories found</h2>
                    <p style="font-size: 14px; color: var(--hl-ink-muted); margin-bottom: 24px;">No articles matched your filter or search query.</p>
                    <a href="<?= $base_path ?>blog/index.php" class="hl-btn-espresso">View All Stories</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
