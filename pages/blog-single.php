<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

$slug = $_GET['slug'] ?? '';
if ($slug === '') {
    http_response_code(404);
    echo 'Not found';
    exit;
}

$postsCol = db()->selectCollection(COL_POSTS);
$catCol = db()->selectCollection(COL_CATEGORIES);
$doc = $postsCol->findOne(['$or' => [['slug' => $slug], ['url' => $slug]]]);
if (!$doc) {
    http_response_code(404);
    echo 'Post not found';
    exit;
}

$post = map_blog_document((array) $doc);
$processed = process_content_headings($post['content']);
$post['content'] = $processed['content'];
$headings = $processed['headings'];

$faqs = [];
if (!empty($post['faqs'])) {
    $faqs = json_decode($post['faqs'], true) ?: [];
}

$trendingPosts = [];
foreach ($postsCol->find(['status' => 'enabled'], ['sort' => ['createdDate' => -1]]) as $d) {
    $trendingPosts[] = map_blog_document((array) $d);
}

$categories = [];
foreach ($catCol->find([], ['sort' => ['created_at' => -1]]) as $c) {
    $categories[] = map_category_document((array) $c);
}

$currentIndex = 0;
foreach ($trendingPosts as $i => $p) {
    if ($p['slug'] === $slug) {
        $currentIndex = $i;
        break;
    }
}
$prevPost = $trendingPosts[$currentIndex - 1] ?? null;
$nextPost = $trendingPosts[$currentIndex + 1] ?? null;

$pageTitle = $post['title'];
$pageDescription = $post['description'] ?? '';
$canonical = public_blog_url($post['url'] ?: $post['slug']);

ob_start();
require __DIR__ . '/../includes/seo-post.php';
$extraHead = ob_get_clean();

$showPosModal = ((int) ($post['category_id'] ?? 0)) === 32;

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
?>
<section class="blog_banner publicblogBanner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1><?= e($post['title']) ?></h1>
                <p class="breadcrumbs">
                    <a class="mr-2" href="https://sisgain.ae"><span class="material-icons blog-meta-icon" style="font-size:18px;vertical-align:middle">home</span></a> /
                    <a class="ml-2 mr-2" href="<?= e(BASE_PATH) ?>/">Blogs</a> /
                    <a class="ml-2" href="<?= e(app_blog_url($post['url'] ?: $post['slug'])) ?>"><?= e($post['title']) ?></a>
                </p>
                <p style="color:#fff;display:flex;gap:10px;flex-wrap:wrap">
                    <span style="display:flex;align-items:center;gap:4px">
                        <span class="material-icons blog-meta-icon">person</span><?= e($post['authorName']) ?>
                    </span> •
                    <span style="display:flex;align-items:center;gap:4px">
                        <span class="material-icons blog-meta-icon">event</span><?= e(format_blog_date($post['createdDate'])) ?>
                    </span>
                </p>
            </div>
            <div class="col-lg-4">
                <img loading="lazy" src="https://sisgain.ae/blogs/blog_banner_right.webp" alt="banner img" />
            </div>
        </div>
    </div>
</section>
<div class="container publicBlog">
    <div class="row">
        <div class="col-lg-9">
            <div class="blog-content-card">
                <img src="<?= e(media_url($post['banner_image'])) ?>" alt="<?= e($post['title']) ?> banner" style="border-radius:5px" />
                <div class="mt-3 blog-post-content"><?= $post['content'] ?></div>
                <?php if ($faqs): ?>
                <div class="faq-section">
                    <h4 class="faqHead">Frequently Asked Questions</h4>
                    <div class="accordion" id="faq-accordion">
                        <?php foreach ($faqs as $i => $faq): ?>
                        <div class="accordion-item">
                            <button type="button" class="faq-toggle" data-index="<?= (int) $i ?>" aria-expanded="false">
                                <h4 class="accordion-title"><?= e($faq['question'] ?? '') ?></h4>
                                <span class="icon" aria-hidden="true"></span>
                            </button>
                            <div class="accordion-content"><p><?= e($faq['answer'] ?? '') ?></p></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                <div class="browse_categroies">
                    <h4>Browse Categories</h4>
                    <div class="browsecategorywidget">
                        <?php foreach ($categories as $cat): ?>
                        <a href="<?= e(app_category_url($cat['slug'])) ?>" class="category-link"><?= e($cat['name']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="author-box">
                    <div class="author-box_inner">
                        <img src="<?= e(media_url($post['authorImg'])) ?>" alt="author" class="author-image" onerror="this.style.display='none'" />
                        <div class="author-info">
                            <h6><?= e($post['authorName']) ?></h6>
                            <p class="publish-date"><?= e(format_blog_date($post['createdDate'], 'd M Y')) ?></p>
                        </div>
                    </div>
                    <div>
                        <?php if ($prevPost): ?>
                        <a href="<?= e(app_blog_url($prevPost['slug'])) ?>" class="btn pr-2 pl-2" style="background:#0a78be;color:#fff;text-decoration:none">‹ Prev</a>
                        <?php else: ?>
                        <button class="btn" style="background:#ccc;cursor:not-allowed;opacity:.5;color:#fff" disabled>‹ Prev</button>
                        <?php endif; ?>
                        <?php if ($nextPost): ?>
                        <a href="<?= e(app_blog_url($nextPost['slug'])) ?>" class="btn px-2" style="background:#0a78be;color:#fff;text-decoration:none">Next ›</a>
                        <?php else: ?>
                        <button class="btn px-2" style="background:#ccc;cursor:not-allowed;opacity:.5;color:#fff" disabled>Next ›</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <section class="trending_sec">
                <div class="toc-container mb-4">
                    <h5 class="sidebar-title">📚 Table of Contents</h5>
                    <span class="footer_sep2"></span>
                    <ul class="toc-list" style="list-style:none;padding-left:0">
                        <?php foreach ($headings as $h): ?>
                        <li class="toc-item" data-id="<?= e($h['id']) ?>">
                            <button type="button" class="toc-link" data-target="<?= e($h['id']) ?>" style="background:none;border:none;color:#333;cursor:pointer;text-align:start;width:100%"><?= e($h['text']) ?></button>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="form-group position-relative trending_search">
                    <input type="search" id="blog-search" class="form-control rounded-pill" placeholder="Search By Keyword" />
                </div>
                <h3>Related Posts</h3>
                <span class="footer_sep2"></span>
                <div class="filtered_posts" id="related-posts">
                    <?php foreach (array_slice($trendingPosts, 0, 50) as $tp): ?>
                    <div class="trending_div" data-title="<?= e(strtolower($tp['title'])) ?>">
                        <a href="<?= e(app_blog_url($tp['slug'])) ?>">
                            <h4><?= e($tp['title']) ?></h4>
                            <p><?= e(mb_substr(strip_html_tags($tp['content']), 0, 100)) ?>...</p>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </div>
</div>
<?php if ($showPosModal): ?>
<div class="modal fade pos-popup" id="popupModal" style="display:none;padding-right:15px;background:#0000008c">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content position-relative">
            <button type="button" class="custom-close" id="pos-popup-close">×</button>
            <div class="modal-body text-center">
                <a href="https://pos.sisgain.ae/" target="_blank" rel="noopener noreferrer">
                    <img src="https://sisgain.ae/assets/images/pos/pos-popup-img.webp" alt="POS Popup Image" />
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<script>window.SHOW_POS_MODAL = <?= $showPosModal ? 'true' : 'false' ?>;</script>
<script src="<?= e(BASE_PATH) ?>/js/blog-single.js"></script>
<?php
require __DIR__ . '/../includes/footer.php';
require __DIR__ . '/../includes/layout-end.php';
