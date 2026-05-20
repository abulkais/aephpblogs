<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

$slug = $_GET['slug'] ?? '';
$postsCol = db()->selectCollection(COL_POSTS);
$catCol = db()->selectCollection(COL_CATEGORIES);

$cat = $catCol->findOne(['slug' => $slug]);
$filter = ['status' => 'enabled'];
if ($cat) {
    $filter['category_id'] = (int) $cat['id'];
}

$posts = [];
foreach ($postsCol->find($filter, ['sort' => ['createdDate' => -1]]) as $doc) {
    $posts[] = map_blog_document((array) $doc);
}

$label = ucfirst(str_replace('-', ' ', $slug));
$showPosModal = ($slug === 'restaurant-pos-software');

$pageTitle = 'Category: ' . $label . ' | SISGAIN Blogs';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
?>
<div class="container mt-5 mb-4">
    <h2 class="mb-4">What do you want to learn in <strong><?= e($label) ?></strong>?</h2>
    <div class="row">
        <?php if (empty($posts)): ?>
            <p>No posts available for this category.</p>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
            <div class="col-xl-3 col-lg-3 col-md-4 col-12">
                <div class="blog-tile">
                    <a href="<?= e(app_blog_url($post['slug'])) ?>">
                        <div class="blog-featured-image">
                            <img src="<?= e(media_url($post['banner_image'])) ?>" class="card-img" alt="<?= e($post['title']) ?>" />
                        </div>
                        <div class="blog-info">
                            <h5 class="card-title"><?= e($post['title']) ?></h5>
                            <div class="d-flex">
                                <span class="text-muted"><?= e(format_blog_date($post['createdDate'])) ?></span>
                                <span> Read More</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php if ($showPosModal): ?>
<div class="modal fade pos-popup show" id="popupModal" style="padding-right:15px;display:block;background:#0000008c">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content position-relative">
            <button type="button" class="custom-close" id="pos-popup-close">×</button>
            <div class="modal-body text-center">
                <a href="https://pos.sisgain.ae/" target="_blank" rel="noopener noreferrer">
                    <img src="https://sisgain.ae/assets/images/pos/pos-popup-img.webp" alt="POS Popup" />
                </a>
            </div>
        </div>
    </div>
</div>
<script>setTimeout(function(){var m=document.getElementById('popupModal');if(m&&window.innerWidth>500)m.style.display='block';},5000);</script>
<?php endif; ?>
<?php
require __DIR__ . '/../includes/footer.php';
require __DIR__ . '/../includes/layout-end.php';
