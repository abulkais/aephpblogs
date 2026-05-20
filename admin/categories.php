<?php
require_once __DIR__ . '/../config/database.php';
$catCol = db()->selectCollection(COL_CATEGORIES);
$postsCol = db()->selectCollection(COL_POSTS);
$categories = [];
foreach ($catCol->find([]) as $c) { $categories[] = map_category_document((array) $c); }
$posts = [];
foreach ($postsCol->find([]) as $p) { $posts[] = map_blog_document((array) $p); }
function count_posts(array $posts, int $catId): int {
    return count(array_filter($posts, fn($p) => (int)($p['category_id']??0) === $catId && ($p['status']??'') === 'enabled'));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/PublicBlog.css" />
<title>Categories</title>
</head>
<body>
<?php require __DIR__ . '/includes/sidebar.php'; ?>
<div class="container">
<h3 class="mt-3 mb-3">Add Categories</h3>
<form id="add-category-form" class="row">
<div class="col-lg-4"><input type="text" name="name" class="form-control" placeholder="Category Name" style="text-transform:capitalize" required /></div>
<div class="col-lg-3"><button type="submit" class="btn btn-block btn-success">Add Category</button></div>
</form>
<h4 class="mt-3 mb-3">All Categories</h4>
<div class="row">
<?php foreach ($categories as $category):
    $count = count_posts($posts, (int)$category['id']); ?>
<div class="col-lg-3">
<a href="<?= e(app_category_url($category['slug'])) ?>" target="_blank">
<div class="category-box"><?= e($category['name']) ?> (<?= $count ?>)</div>
</a>
</div>
<?php endforeach; ?>
</div>
</div>
</div></div>
<script>window.API_BASE=<?= json_encode(BASE_PATH . '/api') ?>;</script>
<script>
document.getElementById('add-category-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  var fd = new FormData(e.target);
  var res = await fetch(window.API_BASE + '/categories', { method: 'POST', body: fd });
  if (res.ok) { alert('Category added'); location.reload(); }
  else alert('Failed to add category');
});
</script>
<script>window.BASE_PATH = <?= json_encode(BASE_PATH) ?>;</script>
<script src="<?= e(BASE_PATH) ?>/js/admin-common.js"></script>
</body>
</html>
