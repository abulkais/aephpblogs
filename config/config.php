<?php
/**
 * Application configuration
 */

declare(strict_types=1);

// App root URL path – always /sisgainae/blogs (CSS/JS load correctly from pages/ too)
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
if (preg_match('#^(.*?/blogs)(?:/|$)#', $scriptName, $m)) {
    $basePath = $m[1];
} else {
    $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    if ($basePath === '' || $basePath === '/') {
        $basePath = '';
    }
}

define('APP_ROOT', dirname(__DIR__));
define('BASE_PATH', $basePath);
define('BASE_URL', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
    . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . BASE_PATH);

// Production site URL (public blog URLs for SEO)
define('SITE_PUBLIC_URL', getenv('SITE_PUBLIC_URL') ?: 'https://sisgain.ae');
define('BLOG_PUBLIC_PATH', getenv('BLOG_PUBLIC_PATH') ?: '/blogs');

// Upload paths
define('UPLOAD_DIR', APP_ROOT . '/uploads');
define('UPLOAD_URL', BASE_PATH . '/uploads');

// Session
define('SESSION_NAME', 'sisgain_blog_admin');

// CSRF token session key
define('CSRF_KEY', '_csrf_token');

// MongoDB
define('MONGO_URI', getenv('MONGO_URI') ?: 'mongodb+srv://vivek_db_user:Pyf4X7twGFbaCoBJ@aeblogs.ynkc1oa.mongodb.net/?appName=AEBLOGS');
define('MONGO_DB', getenv('MONGO_DB') ?: 'aeblogs');

// Collections (match existing MySQL table names)
define('COL_USERS', 'users');
define('COL_POSTS', 'posts');
define('COL_CATEGORIES', 'categories');
define('COL_COMMENTS', 'comments');
define('COL_BODY_IMAGES', 'body_images');
define('COL_SETTINGS', 'settings');

// Upload subdirectories (match legacy paths)
define('UPLOAD_BODY_DIR', 'uploadsBodyImages');
define('UPLOAD_BANNER_DIR', 'uploads/banners');
define('UPLOAD_AUTHOR_DIR', 'uploads/authors');

// Timezone
date_default_timezone_set('Asia/Dubai');

// Error reporting (disable display in production)
$isLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
    || str_contains($_SERVER['HTTP_HOST'] ?? '', 'localhost');
if ($isLocal) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
}
