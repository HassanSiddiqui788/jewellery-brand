<?php
/**
 * Shared Blog Article Reader Template – JARWAYA JEWELS
 * Expects `$articleSlug` and `$base_path` to be set by caller.
 */

require_once __DIR__ . '/posts-data.php';

$article = isset($articleSlug) ? get_journal_article_by_slug((string) $articleSlug) : null;
if (!$article) {
    header('Location: ' . ($base_path ?? '../') . 'blog/index.php');
    exit;
}

$page_title = $article['title'] . ' – JARWAYA JEWELS Journal';
$body_class = 'page page-journal-article page-home-luxury page-luxury-sub';
$current_page = 'journal';
$page_css = ['home-luxury.css?v=6', 'pages-luxury.css?v=1'];
$page_scripts = ['home-luxury.js?v=1'];

$relatedArticles = array_values(array_filter(
    get_journal_articles(),
    static fn(array $a): bool => $a['slug'] !== $article['slug']
));
$relatedArticles = array_slice($relatedArticles, 0, 3);

require_once __DIR__ . '/../includes/header.php';
?>

<main id="main-content" class="site-main">
    <!-- Article Header -->
    <section class="lp-hero is-navy" style="padding-bottom: 108px;" aria-label="Article Header">
        <div class="lp-container-narrow">
            <div class="lp-hero-inner">
                <span class="lp-eyebrow"><?= e($article['category']) ?> &bull; <?= e($article['date']) ?></span>
                <h1 class="lp-hero-title"><?= e($article['title']) ?></h1>
                <p class="lp-hero-sub" style="font-size: 15px; opacity: 0.85;"><?= e($article['read_time']) ?> &bull; JARWAYA JEWELS Editorial</p>
            </div>
        </div>
    </section>

    <!-- Featured Cover Image -->
    <div class="lp-article-cover-wrap hl-reveal">
        <figure class="lp-article-cover">
            <img src="<?= $base_path . e($article['image']) ?>" alt="<?= e($article['title']) ?>">
        </figure>
    </div>

    <!-- Long-Form Editorial Body -->
    <article class="lp-article-body">
        <p class="is-lead"><?= e($article['lead']) ?></p>

        <?php if (!empty($article['sections'][0])): ?>
            <h2><?= e($article['sections'][0]['heading']) ?></h2>
            <p><?= e($article['sections'][0]['body']) ?></p>
        <?php endif; ?>

        <blockquote class="lp-article-quote">
            &ldquo;<?= e($article['quote']) ?>&rdquo;
        </blockquote>

        <?php if (!empty($article['inline_image'])): ?>
            <figure class="lp-article-inline-img hl-reveal">
                <img src="<?= $base_path . e($article['inline_image']) ?>" alt="<?= e($article['title']) ?>" loading="lazy">
            </figure>
        <?php endif; ?>

        <?php foreach (array_slice($article['sections'], 1) as $sec): ?>
            <h2><?= e($sec['heading']) ?></h2>
            <p><?= e($sec['body']) ?></p>
        <?php endforeach; ?>

        <div class="lp-article-footer-bar">
            <a href="<?= $base_path ?>blog/index.php" class="hl-btn-espresso">&larr; Back to Journal</a>

            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--hl-ink-muted); font-weight: 600;">Share:</span>
                <button type="button" id="copy-article-link-btn" class="lp-pill" style="background: var(--hl-espresso-900); border-color: var(--hl-espresso-900); color: var(--hl-ivory) !important; cursor: pointer;">
                    <i class="far fa-copy" aria-hidden="true" style="margin-right: 6px;"></i> Copy Link
                </button>
            </div>
        </div>
    </article>

    <!-- Related Journal Stories -->
    <?php if (!empty($relatedArticles)): ?>
    <section class="lp-related-articles" aria-label="Related Stories">
        <div class="lp-container">
            <div style="text-align: center; margin-bottom: 40px;">
                <span class="lp-eyebrow">Continue Reading</span>
                <h2 style="font-family: var(--hl-font-serif); font-size: clamp(26px, 3vw, 38px); color: var(--hl-ivory); margin: 0;">Related Journal Stories</h2>
            </div>

            <div class="lp-blog-grid">
                <?php foreach ($relatedArticles as $rel): ?>
                    <?php $relUrl = $base_path . 'blog/posts/' . $rel['slug'] . '/index.php'; ?>
                    <article class="lp-blog-card">
                        <a href="<?= e($relUrl) ?>" class="lp-blog-thumb">
                            <img src="<?= $base_path . e($rel['image']) ?>" alt="<?= e($rel['title']) ?>" loading="lazy">
                        </a>
                        <div class="lp-blog-card-body">
                            <div>
                                <span class="lp-article-meta" style="color: var(--hl-navy-900);"><?= e($rel['category']) ?> &bull; <?= e($rel['date']) ?></span>
                                <h3 class="lp-blog-card-title"><a href="<?= e($relUrl) ?>"><?= e($rel['title']) ?></a></h3>
                            </div>
                            <a href="<?= e($relUrl) ?>" class="hl-inline-link" style="color: var(--hl-espresso-900) !important;">Read Article &rarr;</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var copyBtn = document.getElementById('copy-article-link-btn');
    if (copyBtn && navigator.clipboard) {
        copyBtn.addEventListener('click', function () {
            navigator.clipboard.writeText(window.location.href).then(function () {
                copyBtn.innerHTML = '<i class="fas fa-check" aria-hidden="true" style="margin-right:6px;"></i> Copied Link';
                setTimeout(function () {
                    copyBtn.innerHTML = '<i class="far fa-copy" aria-hidden="true" style="margin-right:6px;"></i> Copy Link';
                }, 2200);
            }).catch(function () {});
        });
    }
});
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
