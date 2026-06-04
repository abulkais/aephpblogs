<?php
/** Site-wide footer from project root */
$siteRoot = dirname(__DIR__, 2);

if (!isset($formdata)) {
    $path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if ($path === '' || !str_contains($path, 'blogs')) {
        $formdata = 'Blogs Page';
    } elseif (preg_match('#blogs/author/([^/]+)#', $path, $m)) {
        $formdata = 'Blogs / Author / ' . ucwords(str_replace('-', ' ', $m[1]));
    } elseif (str_ends_with($path, 'blogs/author') || str_ends_with($path, 'blogs/author/')) {
        $formdata = 'Blogs / Authors';
    } else {
        $slug = basename($path);
        $formdata = 'Blogs / ' . ucwords(str_replace('-', ' ', $slug));
    }
}

$cwd = getcwd();
chdir($siteRoot);
ob_start();
require $siteRoot . '/assets/includes-new/footer.php';
$footerHtml = (string) ob_get_clean();
chdir($cwd);

echo rewrite_site_asset_paths($footerHtml);
