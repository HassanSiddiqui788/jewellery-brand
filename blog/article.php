<?php
/**
 * Blog Article Dispatcher – JARWAYA JEWELS
 */
require_once __DIR__ . '/../includes/config.php';
$base_path = '../';
$articleSlug = trim((string) ($_GET['post'] ?? ''));

if ($articleSlug !== '') {
    include __DIR__ . '/article-template.php';
    exit;
}

header('Location: ' . site_url('blog/index.php', $base_path));
exit;
