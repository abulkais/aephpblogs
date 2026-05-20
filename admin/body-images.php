<?php
require_once __DIR__ . '/../config/database.php';
$images = [];
foreach (db()->selectCollection(COL_BODY_IMAGES)->find([], ['sort' => ['created_at' => -1]]) as $doc) {
    $images[] = map_body_image_document((array) $doc);
}
$imgBase = BASE_URL;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/PublicBlog.css" />
<title>Body Images</title>
<style>
.add_img { position: relative; }
.copy-icon {
  position: absolute;
  top: 4px;
  right: 8px;
  cursor: pointer;
  background: #fff;
  border-radius: 50%;
  padding: 6px 8px;
  box-shadow: 0 1px 4px rgba(0,0,0,.2);
  z-index: 2;
  line-height: 1;
}
.copy-icon.copied { background: #d4edda; }
.copy-icon .bi { font-family: bootstrap-icons !important; font-size: 16px; color: #000; }
</style>
</head>
<body>
<?php require __DIR__ . '/includes/sidebar.php'; ?>
<div class="container mt-3">
<h3>Add Images</h3>
<form id="body-image-form" enctype="multipart/form-data">
<div class="form-group"><input id="file-input" type="file" name="bodyImages" class="form-control" accept="image/webp" required /></div>
<button type="submit" class="btn btn-success"><i class="bi bi-cloud-upload-fill"></i> Upload Image</button>
</form>
<div class="row mt-5" id="image-grid"></div>
<div id="load-more-images-wrap" class="blog-load-more-wrap" style="<?= count($images) <= 6 ? 'display:none' : '' ?>">
<button type="button" class="btn btn-primary" id="load-more-images">Load More Images</button>
</div>
</div>
</div></div>
<script>
window.API_BASE = <?= json_encode(BASE_PATH . '/api') ?>;
window.BASE_PATH = <?= json_encode(BASE_PATH) ?>;
window.ALL_IMAGES = <?= json_encode($images, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
window.IMG_BASE = <?= json_encode($imgBase) ?>;
</script>
<script src="<?= e(BASE_PATH) ?>/js/admin-common.js"></script>
<script src="<?= e(BASE_PATH) ?>/js/admin-body-images.js"></script>
</body>
</html>
