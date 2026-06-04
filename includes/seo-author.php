<?php
/**
 * SEO meta tags for author profile pages
 */
if (empty($author)) {
    return;
}

$authorUrl = app_author_url($author['slug']);
$publicAuthorUrl = rtrim(SITE_PUBLIC_URL, '/') . BLOG_PUBLIC_PATH . '/author/' . rawurlencode($author['slug']);

$metaTitle = trim((string) ($author['meta_title'] ?? ''));
if ($metaTitle === '') {
    $metaTitle = ($author['name'] ?? 'Author') . ' | Author';
}

$metaDescription = trim((string) ($author['meta_description'] ?? ''));
if ($metaDescription === '') {
    $shortDesc = trim((string) ($author['short_description'] ?? ''));
    $longDesc = trim((string) ($author['long_description'] ?? ''));
    $metaDescription = strip_html_tags($shortDesc ?: mb_substr($longDesc, 0, 160));
}

$ogImagePath = trim((string) ($author['og_image'] ?? ''));
if ($ogImagePath === '') {
    $ogImagePath = trim((string) ($author['profile_image'] ?? ''));
}
$ogImage = $ogImagePath !== '' ? media_url($ogImagePath) : (rtrim(SITE_PUBLIC_URL, '/') . '/assets/images/sisgain-ae-og-image.webp');

$schemaMarkup = trim((string) ($author['schema_markup'] ?? ''));
?>
<meta name="author" content="<?= e($author['name'] ?? 'SISGAIN') ?>" />
<meta property="og:type" content="profile" />
<meta property="og:url" content="<?= e($publicAuthorUrl) ?>" />
<meta property="og:title" content="<?= e($metaTitle) ?>" />
<meta property="og:description" content="<?= e($metaDescription) ?>" />
<meta property="og:image" content="<?= e($ogImage) ?>" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="630" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="<?= e($metaTitle) ?>" />
<meta name="twitter:description" content="<?= e($metaDescription) ?>" />
<meta name="twitter:image" content="<?= e($ogImage) ?>" />
<meta name="twitter:url" content="<?= e($publicAuthorUrl) ?>" />
<?php if ($schemaMarkup !== ''): ?>
<?php if (stripos($schemaMarkup, '<script') === 0): ?>
<?= $schemaMarkup ?>
<?php else: ?>
<script type="application/ld+json"><?= $schemaMarkup ?></script>
<?php endif; ?>
<?php else: ?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ProfilePage',
    'mainEntity' => [
        '@type' => 'Person',
        'name' => $author['name'] ?? '',
        'description' => $metaDescription,
        'image' => $ogImage,
        'url' => $publicAuthorUrl,
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>
