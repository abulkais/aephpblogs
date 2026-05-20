<?php
require_once __DIR__ . '/../config/database.php';
$postsCol = db()->selectCollection(COL_POSTS);
$catCol = db()->selectCollection(COL_CATEGORIES);
$all = iterator_to_array($postsCol->find([]));
$authors = array_unique(array_filter(array_map(fn($p) => $p['authorName'] ?? '', $all)));
$totalCats = $catCol->countDocuments();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Dashboard | SISGAIN Blog Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/PublicBlog.css" />
</head>
<body>
<?php require __DIR__ . '/includes/sidebar.php'; ?>
<div class="dashboard-container">
<div class="container py-4">
<h3 class="mb-4">Dashboard Overview</h3>
<div class="row">
<div class="col-md-3 mb-4"><div class="dashborad_box"><h5 class="card-title">Total Blogs</h5><p class="card-value"><?= count($all) ?></p></div></div>
<div class="col-md-3 mb-4"><div class="dashborad_box"><h5 class="card-title">Total Authors</h5><p class="card-value"><?= count($authors) ?></p></div></div>
<div class="col-md-3 mb-4"><div class="dashborad_box"><h5 class="card-title">Total Categories</h5><p class="card-value"><?= (int) $totalCats ?></p></div></div>
</div>
</div>
</div>
</div></div></div>
<script>window.BASE_PATH = <?= json_encode(BASE_PATH) ?>;</script>
<script src="<?= e(BASE_PATH) ?>/js/admin-common.js"></script>
</body>
</html>
