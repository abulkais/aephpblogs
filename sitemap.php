<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

header('Content-Type: application/xml; charset=utf-8');
$base = SITE_PUBLIC_URL . BLOG_PUBLIC_PATH;
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<url><loc><?= e($base) ?></loc><changefreq>daily</changefreq><priority>1.0</priority></url>
<?php foreach (db()->selectCollection(COL_POSTS)->find(['status' => 'enabled']) as $doc):
    $p = map_blog_document((array) $doc); ?>
<url><loc><?= e($base . '/' . rawurlencode($p['slug'])) ?></loc><lastmod><?= e(substr($p['createdDate'] ?? '', 0, 10)) ?></lastmod><changefreq>weekly</changefreq><priority>0.8</priority></url>
<?php endforeach; ?>
</urlset>
