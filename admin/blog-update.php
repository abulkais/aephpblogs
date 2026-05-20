<?php
require_once __DIR__ . '/../config/database.php';
$slug = $slug ?? trim($_GET['route'] ?? '', '/');
$doc = db()->selectCollection(COL_POSTS)->findOne(['$or' => [['slug' => $slug], ['url' => $slug]]]);
if (!$doc) { echo 'Post not found'; return; }
$post = map_blog_document((array) $doc);
$apiBase = BASE_PATH . '/api';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/PublicBlog.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jodit/3.24.9/jodit.min.css" />
<title>Update: <?= e($post['title']) ?></title>
</head>
<body>
<?php require __DIR__ . '/includes/sidebar.php'; ?>
<div class="container mt-3 mb-3">
<form id="update-blog-form" data-slug="<?= e($post['slug']) ?>">
<div class="form-group"><label>Title</label><input class="form-control" name="title" value="<?= e($post['title']) ?>" required /></div>
<div class="form-group"><label>Keywords</label><input class="form-control" name="keywords" value="<?= e($post['keywords']) ?>" /></div>
<div class="form-group"><label>Description</label><textarea class="form-control" name="description" rows="3" required><?= e($post['description']) ?></textarea></div>
<div class="form-group"><label>Slug</label><input class="form-control" readonly style="cursor:not-allowed" value="<?= e($post['url']) ?>" /></div>
<div class="form-group"><label>Banner Image (webp, optional)</label><input class="form-control" type="file" name="bannerImage" accept="image/webp" />
<?php if ($post['banner_image']): ?><p>Current: <img src="<?= e(BASE_URL . $post['banner_image']) ?>" style="width:100px;height:auto;margin-top:1rem" alt="" /></p><?php endif; ?>
</div>
<div class="form-group"><label>Content</label><textarea id="editor"><?= $post['content'] ?></textarea></div>
<button class="btn btn-success" type="submit">Update Post</button>
</form>
</div>
</div></div></div>
<script>window.API_BASE=<?= json_encode($apiBase) ?>;window.POST_SLUG=<?= json_encode($post['slug']) ?>;</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jodit/3.24.9/jodit.min.js"></script>
<script>window.BASE_PATH = <?= json_encode(BASE_PATH) ?>;</script>
<script src="<?= e(BASE_PATH) ?>/js/admin-common.js"></script>
<script src="<?= e(BASE_PATH) ?>/js/admin-blog-update.js"></script>
</body>
</html>
