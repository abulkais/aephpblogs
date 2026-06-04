<?php
require_once __DIR__ . '/../config/database.php';
$authors = [];
foreach (db()->selectCollection(COL_AUTHORS)->find([], ['sort' => ['name' => 1]]) as $doc) {
    $authors[] = map_author_document((array) $doc);
}
$apiBase = BASE_PATH . '/api';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Authors | Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/PublicBlog.css" />
<link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/authors.css" />
</head>
<body class="admin-authors-page">
<?php require __DIR__ . '/includes/sidebar.php'; ?>
<div class="container mt-3 mb-5">
<h2 class="admin-authors-page-title">Manage Authors</h2>
<p class="text-muted mb-4">Create author profiles here. When adding a blog post, only the author dropdown is used — details come from this page.</p>

<form id="author-form" class="card admin-author-form-card" enctype="multipart/form-data">
<div class="card-header">Add / Edit Author</div>
<div class="card-body">
<input type="hidden" name="author_id" id="author_id" value="" />
<div class="row">
<div class="col-lg-5">
<div class="form-group"><label>Name <span class="text-danger">*</span></label><input class="form-control" name="name" id="author_name" required /></div>
<div class="form-group"><label>URL slug</label><input class="form-control" name="slug" id="author_slug" placeholder="auto-generated from name" /></div>
<div class="form-group"><label>Short description</label><input class="form-control" name="short_description" id="author_short" maxlength="500" placeholder="e.g. CEO & Director" /></div>
<div class="form-group"><label>LinkedIn URL</label><input class="form-control" name="linkedin_url" id="author_linkedin" type="url" placeholder="https://linkedin.com/in/..." /></div>
<div class="form-group"><label>Page title (SEO)</label><input class="form-control" name="meta_title" id="author_meta_title" maxlength="200" placeholder="Browser title &amp; og:title for author page" /></div>
<div class="form-group"><label>Page description (SEO)</label><textarea class="form-control" name="meta_description" id="author_meta_description" rows="2" maxlength="500" placeholder="Meta description &amp; og:description"></textarea></div>
</div>
<div class="col-lg-7">
<div class="form-group"><label>Long description (bio)</label><textarea class="form-control" name="long_description" id="author_long" rows="7" placeholder="Full author biography shown on blog posts and author page"></textarea></div>
<div class="form-group">
<label>Profile image (webp) <span class="text-danger" id="img-required-mark">*</span></label>
<input class="form-control" type="file" name="profile_image" id="author_image" accept="image/webp" />
<small class="text-muted" id="author_image_hint">Required for new authors. When editing, leave empty to keep the current photo.</small>
<div id="author_image_preview" class="mt-3"></div>
</div>
<div class="form-group">
<label>OG image (webp)</label>
<input class="form-control" type="file" name="og_image" id="author_og_image" accept="image/webp" />
<small class="text-muted">Optional. Used for social sharing. Leave empty to use profile image.</small>
<div id="author_og_image_preview" class="mt-3"></div>
</div>
<div class="form-group">
<label>Schema markup (JSON-LD)</label>
<textarea class="form-control font-monospace" name="schema_markup" id="author_schema" rows="8" placeholder='{"@context":"https://schema.org","@type":"Person",...}'></textarea>
<small class="text-muted">Optional custom schema JSON or full &lt;script type="application/ld+json"&gt; block.</small>
</div>
</div>
</div>
<button type="submit" class="btn btn-success" id="author_submit_btn">Save Author</button>
<button type="button" class="btn btn-outline-secondary ml-2" id="author_reset_btn">Clear form</button>
</div>
</form>

<div class="admin-authors-list-card">
<table class="table table-hover mb-0">
<thead><tr><th></th><th>Name</th><th>Role</th><th>Slug</th><th>LinkedIn</th><th>Actions</th></tr></thead>
<tbody id="authors-table-body">
<?php if ($authors === []): ?>
<tr><td colspan="6" class="text-center text-muted py-4">No authors yet. Create one above.</td></tr>
<?php endif; ?>
<?php foreach ($authors as $a):
    $thumb = !empty($a['profile_image']) ? media_url($a['profile_image']) : '';
?>
<tr data-id="<?= (int) $a['id'] ?>">
<td><?php if ($thumb): ?><img src="<?= e($thumb) ?>" alt="" class="admin-authors-thumb" /><?php else: ?>—<?php endif; ?></td>
<td><strong><?= e($a['name']) ?></strong></td>
<td><?= e(mb_substr($a['short_description'] ?? '', 0, 40)) ?: '—' ?></td>
<td><code class="small"><?= e($a['slug']) ?></code></td>
<td><?php if (!empty($a['linkedin_url'])): ?><a href="<?= e($a['linkedin_url']) ?>" target="_blank" rel="noopener">LinkedIn</a><?php else: ?>—<?php endif; ?></td>
<td class="text-nowrap">
<a href="<?= e(app_author_url($a['slug'])) ?>" class="btn btn-sm btn-outline-info" target="_blank" rel="noopener">View</a>
<button type="button" class="btn btn-sm btn-primary author-edit" data-author="<?= htmlspecialchars(json_encode($a, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>">Edit</button>
<button type="button" class="btn btn-sm btn-danger author-delete" data-id="<?= (int) $a['id'] ?>">Delete</button>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
</div></div></div>
<script>window.API_BASE = <?= json_encode($apiBase) ?>;</script>
<script>window.BASE_PATH = <?= json_encode(BASE_PATH) ?>;</script>
<script>window.SITE_URL = <?= json_encode(BASE_URL) ?>;</script>
<script src="<?= e(BASE_PATH) ?>/js/admin-common.js"></script>
<script src="<?= e(BASE_PATH) ?>/js/admin-authors.js"></script>
</body>
</html>
