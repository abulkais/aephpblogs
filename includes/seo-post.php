<?php
/**
 * SEO meta tags for single blog post (matches seo.jsx)
 */
if (empty($post)) {
    return;
}
$blogUrl = SITE_PUBLIC_URL . BLOG_PUBLIC_PATH . '/' . rawurlencode($post['url'] ?? $post['slug']);
$imgPath = $post['banner_image'] ?? '';
$ogImage = str_starts_with($imgPath, 'http') ? $imgPath : (BASE_URL . $imgPath);
$faqs = [];
if (!empty($post['faqs'])) {
    $faqs = is_string($post['faqs']) ? json_decode($post['faqs'], true) : $post['faqs'];
    if (!is_array($faqs)) {
        $faqs = [];
    }
}
?>
<meta name="user-interest" content="<?= e($post['keywords'] ?? '') ?>" />
<meta name="author" content="<?= e($post['authorName'] ?? 'SISGAIN') ?>" />
<meta name="coverage" content="Worldwide" />
<meta property="og:type" content="blogs" />
<meta property="og:url" content="<?= e($blogUrl) ?>" />
<meta property="og:title" content="<?= e($post['title']) ?>" />
<meta property="og:description" content="<?= e($post['description'] ?? '') ?>" />
<meta property="og:image" content="<?= e($ogImage) ?>" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="630" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="<?= e($post['title']) ?>" />
<meta name="twitter:description" content="<?= e($post['description'] ?? '') ?>" />
<meta name="twitter:image" content="<?= e($ogImage) ?>" />
<meta name="twitter:url" content="<?= e($blogUrl) ?>" />
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $blogUrl],
    'headline' => $post['title'],
    'description' => $post['description'] ?? '',
    'image' => $ogImage,
    'author' => ['@type' => 'Person', 'name' => $post['authorName'] ?? 'SISGAIN'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org/',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_PUBLIC_URL . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blogs', 'item' => SITE_PUBLIC_URL . BLOG_PUBLIC_PATH],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => $blogUrl],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php if ($faqs): ?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn($f) => [
        '@type' => 'Question',
        'name' => $f['question'] ?? '',
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer'] ?? ''],
    ], $faqs),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>
