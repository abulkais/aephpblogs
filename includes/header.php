<?php
/**
 * Common HTML head – same assets as React public/index.html
 */
$pageTitle = $pageTitle ?? 'SISGAIN Blogs';
$pageDescription = $pageDescription ?? '';
$canonical = $canonical ?? (SITE_PUBLIC_URL . BLOG_PUBLIC_PATH);
$extraHead = $extraHead ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= e($pageTitle) ?></title>
    <?php if ($pageDescription): ?>
    <meta name="description" content="<?= e($pageDescription) ?>" />
    <?php endif; ?>
    <link rel="canonical" href="<?= e($canonical) ?>" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/PublicBlog.css" />
    <link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/public-icons.css" />
    <link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/Navbar.css" />
    <link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/footer.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/react-toastify@10.0.6/dist/ReactToastify.min.css" />
    <?= $extraHead ?>
</head>
<body>
