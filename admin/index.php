<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$route = trim($_GET['route'] ?? 'dashboard', '/');
$map = [
    'dashboard' => 'dashboard.php',
    'blogmanage' => 'blog-manage.php',
    'posts' => 'blog-posts.php',
    'bodyimage' => 'body-images.php',
    'add-categroies' => 'categories.php',
    'authors' => 'authors.php',
];

if (isset($map[$route])) {
    require __DIR__ . '/' . $map[$route];
    exit;
}

if ($route !== '') {
    $slug = $route;
    require __DIR__ . '/blog-update.php';
    exit;
}

require __DIR__ . '/dashboard.php';
