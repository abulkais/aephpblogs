<?php
/** Site-wide navbar from project root */
$siteRoot = dirname(__DIR__, 2);
$cwd = getcwd();
chdir($siteRoot);
ob_start();
require $siteRoot . '/assets/includes-new/transparent-navbar.php';
$navbarHtml = (string) ob_get_clean();
chdir($cwd);

echo rewrite_site_asset_paths($navbarHtml);
