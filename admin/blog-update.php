<?php
require_once __DIR__ . '/../config/database.php';
$slug = $slug ?? trim($_GET['route'] ?? '', '/');
$doc = db()->selectCollection(COL_POSTS)->findOne(['$or' => [['slug' => $slug], ['url' => $slug]]]);
if (!$doc) { echo 'Post not found'; return; }
$post = map_blog_document((array) $doc);
$initialFaqs = [];
if (!empty($post['faqs'])) {
    $decodedFaqs = json_decode((string) $post['faqs'], true);
    if (is_array($decodedFaqs)) {
        $initialFaqs = $decodedFaqs;
    }
}
$categories = [];
foreach (db()->selectCollection(COL_CATEGORIES)->find([], ['sort' => ['name' => 1]]) as $c) {
    $categories[] = map_category_document((array) $c);
}
$authors = [];
foreach (db()->selectCollection(COL_AUTHORS)->find([], ['sort' => ['name' => 1]]) as $a) {
    $authors[] = map_author_document((array) $a);
}
$apiBase = BASE_PATH . '/api';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/PublicBlog.css" />
<link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/authors.css" />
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

  
    <div class="form-group">
      <label>URL / Slug</label>
      <input class="form-control" name="url" value="<?= e($post['url']) ?>" required />
    </div>
    <div class="row">
  <div class="col-lg-6">
    <div class="form-group">
      <label>Category</label>
      <select class="form-control" name="category" required>
        <option value="">Select category</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int) $cat['id'] ?>" <?= ((int) ($post['category_id'] ?? 0) === (int) $cat['id']) ? 'selected' : '' ?>>
            <?= e($cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="col-lg-12">
    <?php require __DIR__ . '/includes/author-post-fields.php'; ?>
  </div>

<div class="col-lg-6">
<div class="form-group"><label>Banner Image (webp, optional)</label><input class="form-control" type="file" name="bannerImage" accept="image/webp" />
<?php if ($post['banner_image']): ?><p>Current: <img src="<?= e(BASE_URL . $post['banner_image']) ?>" style="width:50px;height:50px;margin-top:1rem; border-radius: 50%;" alt="" /></p><?php endif; ?>
</div>
</div>
</div>
<div class="form-group"><label>Content</label><textarea id="editor"><?= $post['content'] ?></textarea></div>
<div class="form-group">
  <label>FAQs (optional)</label>
  <div id="faq-list"></div>
  <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-faq-btn">+ Add FAQ</button>
</div>
<button class="btn btn-success" type="submit">Update Post</button>
</form>
</div>
</div></div></div>
<script>
window.API_BASE = <?= json_encode($apiBase) ?>;
window.POST_SLUG = <?= json_encode($post['slug']) ?>;
window.INITIAL_FAQS = <?= json_encode($initialFaqs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.AUTHORS_LIST = <?= json_encode($authors, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
window.SITE_URL = <?= json_encode(BASE_URL) ?>;
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jodit/3.24.9/jodit.min.js"></script>
<script>window.BASE_PATH = <?= json_encode(BASE_PATH) ?>;</script>
<script src="<?= e(BASE_PATH) ?>/js/admin-common.js"></script>
<script src="<?= e(BASE_PATH) ?>/js/admin-author-fields.js"></script>
<script src="<?= e(BASE_PATH) ?>/js/admin-blog-update.js"></script>
</body>
</html>
