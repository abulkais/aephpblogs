<?php
require_once __DIR__ . '/../config/database.php';
$categories = [];
foreach (db()->selectCollection(COL_CATEGORIES)->find([]) as $c) {
    $categories[] = map_category_document((array) $c);
}
$apiBase = BASE_PATH . '/api';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Add Blog | Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/PublicBlog.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jodit/3.24.9/jodit.min.css" />
</head>

<body>
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <div class="container mt-3 mb-3">
        <form id="add-blog-form">
            <div class="form-group"><label>Title</label><input class="form-control" name="title" id="title" placeholder="Enter Title" required /></div>
            <div class="form-group"><label>Keywords</label><input class="form-control" name="keywords" placeholder="Enter Keywords" /></div>
            <div class="form-group"><label>Description</label><textarea class="form-control" name="description" rows="2" placeholder="Enter Description" required></textarea></div>
            <div class="form-group"><label>Banner Image (webp)</label><input class="form-control" type="file" name="bannerImage" accept="image/webp" required /></div>
            <div class="form-group"><label>URL</label><input class="form-control" name="url" id="url" placeholder="Enter URL" required /></div>
            <div class="row">
                <div class="col-lg-4">
                    <div class="form-group">
                        <label>Category</label>
                        <select class="form-control" name="category" required>
                            <option value="">Select category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">

                        <div class="form-group"><label>Author Name</label><input class="form-control" name="authorName" required /></div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="form-group">
                        <div class="form-group"><label>Author Image (webp)</label><input class="form-control" type="file" name="authorImg" accept="image/webp" required /></div>
                    </div>
                </div>
            </div>
                <div class="form-group"><label>Content</label><textarea id="editor" name="content"></textarea></div>
                <button class="btn btn-success" type="submit">Add Post</button>
        </form>
    </div>
    </div>
    </div>
    </div>
    <script>
        window.API_BASE = <?= json_encode($apiBase) ?>;
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jodit/3.24.9/jodit.min.js"></script>
    <script>window.BASE_PATH = <?= json_encode(BASE_PATH) ?>;</script>
<script src="<?= e(BASE_PATH) ?>/js/admin-common.js"></script>
<script src="<?= e(BASE_PATH) ?>/js/admin-blog-posts.js"></script>
</body>

</html>