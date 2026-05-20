<?php
require_once __DIR__ . '/../config/database.php';
$postsCol = db()->selectCollection(COL_POSTS);
$posts = [];
foreach ($postsCol->find([], ['sort' => ['createdDate' => -1]]) as $doc) {
    $posts[] = map_blog_document((array) $doc);
}
$imgBase = BASE_URL;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/PublicBlog.css" />
<title>Manage Blogs</title>
<style>
.admin-action-btn { min-width: 36px; padding: 4px 8px; }
.admin-action-btn .bi { font-size: 15px; line-height: 1; vertical-align: middle; }
</style>
</head>
<body>
<?php require __DIR__ . '/includes/sidebar.php'; ?>
<div class="container-fluid">
<div class="d-flex mt-4 flex-wrap" style="justify-content:space-between;gap:10px">
<div class="form-group mb-0">
<select class="form-control" id="pagination-count">
<option value="10">Show 10 Entries</option>
<option value="50">Show 50 Entries</option>
<option value="100">Show 100 Entries</option>
<option value="99999">Show Infinite Entries</option>
</select>
</div>
<div class="form-group mb-0">
<input type="search" id="blog-search-admin" class="form-control" placeholder="Search Blog" autocomplete="off" />
</div>
</div>
<div class="table-responsive">
<table class="table table-bordered table-striped table-hover" id="blog-table">
<thead style="position:sticky;top:1px;background:#000;color:#fff;z-index:1">
<tr><th>#</th><th>Title</th><th>Author</th><th>Date</th><th>Action</th></tr>
</thead>
<tbody id="blog-table-body">
<?php foreach ($posts as $i => $post): ?>
<tr data-title="<?= e(strtolower($post['title'])) ?>" data-slug="<?= e($post['slug']) ?>" data-status="<?= e($post['status']) ?>">
<td class="row-num"><?= $i + 1 ?></td>
<td style="width:40%"><?= e($post['title']) ?></td>
<td class="author_and_Img"><span><?= e($post['authorName']) ?></span>
<img src="<?= e(media_url($post['authorImg'])) ?>" style="width:40px;height:40px;border-radius:100px;margin-left:5px" alt="" onerror="this.style.display='none'" /></td>
<td><?= e(format_blog_date($post['createdDate'], 'd MMM yyyy / h:i a')) ?></td>
<td class="text-nowrap">
<button type="button" class="btn btn-<?= $post['status'] === 'disabled' ? 'danger' : 'success' ?> btn-sm mr-1 admin-action-btn btn-toggle-status" title="<?= $post['status'] === 'disabled' ? 'Enable post' : 'Disable post' ?>" data-slug="<?= e($post['slug']) ?>">
<i class="bi <?= $post['status'] === 'disabled' ? 'bi-eye-slash-fill' : 'bi-globe2' ?>"></i>
</button>
<a href="<?= e(BASE_PATH) ?>/admin/<?= e(rawurlencode($post['slug'])) ?>" class="btn btn-info btn-sm mr-1 admin-action-btn" title="Edit"><i class="bi bi-pencil-fill"></i></a>
<a href="<?= e(app_blog_url($post['slug'])) ?>" class="btn btn-success btn-sm mr-1 admin-action-btn" target="_blank" rel="noopener noreferrer" title="View public"><i class="bi bi-box-arrow-up-right"></i></a>
<button type="button" class="btn btn-danger btn-sm admin-action-btn btn-delete-post" title="Delete" data-slug="<?= e($post['slug']) ?>"><i class="bi bi-trash-fill"></i></button>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
</div></div>
<script>
window.API_BASE = <?= json_encode(BASE_PATH . '/api') ?>;
window.BASE_PATH = <?= json_encode(BASE_PATH) ?>;
</script>
<script src="<?= e(BASE_PATH) ?>/js/admin-common.js"></script>
<script src="<?= e(BASE_PATH) ?>/js/admin-blog-manage.js"></script>
</body>
</html>
