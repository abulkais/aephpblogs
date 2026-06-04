<?php
if (!defined('BASE_PATH')) {
    require_once __DIR__ . '/../../config/config.php';
}
$currentRoute = trim($_GET['route'] ?? 'dashboard', '/');
require_once __DIR__ . '/../../includes/admin-assets.php';
?>
<div class="container-fluid">
<div class="row">
<div class="col-xxl-2 col-xl-2 col-lg-3 col-md-3 col-sm-4 pr-0 pl-0">
<aside>
<div class="aside_inner_section">
<img src="https://sisgain.ae/assets/images/home/white-logo.webp" style="width:auto;height:40px;margin-bottom:2rem" alt="Logo" />
<a href="<?= e(BASE_PATH) ?>/admin/dashboard"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
<a href="<?= e(BASE_PATH) ?>/admin/blogmanage"><i class="bi bi-list-ul"></i> Blog Lists</a>
<a href="<?= e(BASE_PATH) ?>/admin/posts"><i class="bi bi-plus-lg"></i> Add Blogs</a>
<a href="<?= e(BASE_PATH) ?>/admin/bodyimage" target="_blank"><i class="bi bi-images"></i> Body Images</a>
<a href="<?= e(BASE_PATH) ?>/admin/add-categroies" target="_blank"><i class="bi bi-folder2-open"></i> Add Categories</a>
<a href="<?= e(BASE_PATH) ?>/admin/authors"><i class="bi bi-person-badge"></i> Authors</a>
<a href="#" id="admin-logout-link"><i class="bi bi-box-arrow-right"></i> Log Out</a>
</div>
</aside>
</div>
<div class="col-xxl-10 col-xl-10 col-lg-9 col-md-9 col-sm-8 pr-0 pl-0">
