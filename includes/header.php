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
    <link rel="icon" type="image/webp" href="https://sisgain.ae/assets/images/favicon.webp" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/PublicBlog.css" />
    <link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/authors.css" />
    <link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/public-icons.css" />
    <link rel="stylesheet" href="<?= e(SITE_PUBLIC_URL) ?>/assets/css-new/navbar.css" />
    <link rel="stylesheet" href="<?= e(SITE_PUBLIC_URL) ?>/assets/css-new/footer.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/react-toastify@10.0.6/dist/ReactToastify.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <?= $extraHead ?>
</head>
<body>
