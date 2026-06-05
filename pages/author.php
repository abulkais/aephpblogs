<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

$slug = trim((string) ($_GET['slug'] ?? ''));

/* ─── All authors directory: /author ─── */
if ($slug === '') {
    $allAuthors = [];
    foreach (db()->selectCollection(COL_AUTHORS)->find([], ['sort' => ['name' => 1]]) as $doc) {
        $allAuthors[] = map_author_document((array) $doc);
    }

  $pageTitle = 'Author at SISGAIN | Digital Transformation & Technology Insights';

$pageDescription = 'Meet the expert contributors at SISGAIN. Explore insights on AI, software, cloud computing, cybersecurity, app development, and digital transformation.';

$canonical = 'https://sisgain.ae/blogs/author/';

ob_start();
?>

<meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1" />

<link rel="canonical" href="<?= e($canonical) ?>" />

<meta property="og:type" content="profile" />
<meta property="og:title" content="Author at SISGAIN" />
<meta property="og:description" content="Technology experts sharing insights on AI, software, cloud solutions, cybersecurity, and digital transformation." />
<meta property="og:url" content="<?= e($canonical) ?>" />
<meta property="og:site_name" content="SISGAIN" />
<meta property="og:image" content="https://sisgain.ae/blogs/assets/images/authors-banner.webp" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="630" />
<meta property="og:image:alt" content="SISGAIN Authors and Technology Experts" />

<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Author at SISGAIN" />
<meta name="twitter:description" content="Explore expert technology insights from SISGAIN authors." />
<meta name="twitter:image" content="https://sisgain.ae/blogs/assets/images/authors-banner.webp" />
<meta name="twitter:image:alt" content="SISGAIN Authors and Technology Experts" />

<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"BreadcrumbList",
  "itemListElement":[
    {
      "@type":"ListItem",
      "position":1,
      "name":"Home",
      "item":"https://sisgain.ae/"
    },
    {
      "@type":"ListItem",
      "position":2,
      "name":"Home",
      "item":"https://sisgain.ae/blogs/"
    },
    {
      "@type":"ListItem",
      "position":3,
      "name":"Authors",
      "item":"https://sisgain.ae/blogs/author/"
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "SISGAIN",
  "image": "https://sisgain.ae/assets/images/main_logo.webp",
  "@id": "https://sisgain.ae/#localbusiness",
  "url": "https://sisgain.ae/",
  "telephone": "+971 56-848-5757",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "DUQE FREEZONE Quarter Deck, Queen Elizabeth 2, Mina Rashid",
    "addressLocality": "Dubai",
    "postalCode": "554789",
    "addressCountry": "AE"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 25.262759208470932,
    "longitude": 55.28110446375672
  },
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": [
      "Monday",
      "Tuesday",
      "Wednesday",
      "Thursday",
      "Friday",
      "Saturday",
      "Sunday"
    ],
    "opens": "00:00",
    "closes": "23:59"
  } 
}
</script>
 
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "SISGAIN",
  "alternateName": "SISGAIN Technologies",
  "url": "https://sisgain.ae/",
  "logo": "https://sisgain.ae/assets/images/main_logo.webp",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+971 56-848-5757",
    "contactType": "customer service",
    "areaServed": ["AE"],
    "availableLanguage": "en"
  },
  "sameAs": [
    "https://www.facebook.com/SISGAIN/",
    "https://twitter.com/spectrum1995",
    "https://www.instagram.com/sisgainofficial",
    "https://www.youtube.com/@SISGAIN",
    "https://www.linkedin.com/company/sisgain/"
  ]
}
</script>

<?php
$extraHead = ob_get_clean();
    require __DIR__ . '/../includes/header.php';
    require __DIR__ . '/../includes/navbar.php';
    $url = "authors";

    ?>
    <section class="author-page-banner author-page-banner--directory">
        <div class="author-page-banner__bg"></div>
        <div class="container author-page-banner__inner">
            <!-- <p class="author-page-banner__eyebrow">Blog Authors</p> -->
            <h1 class="author-page-banner__name">Our Authors</h1>
            <nav class="author-page-banner__crumbs" aria-label="Breadcrumb">
                <a href="https://sisgain.ae">Home</a>
                <span aria-hidden="true">/</span>
                <a href="<?= e(BASE_PATH) ?>/">Blogs</a>
                <span aria-hidden="true">/</span>
                <span>Authors</span>
            </nav>
        </div>
    </section>

    <div class="container author-page-body publicBlog">
        <?php if ($allAuthors === []): ?>
        <p class="author-page-empty text-muted">No authors published yet.</p>
        <?php else: ?>
        <div class="row author-directory-grid">
            <?php foreach ($allAuthors as $a):
                $aImg = !empty($a['profile_image']) ? media_url($a['profile_image']) : '';
                $aShort = trim((string) ($a['short_description'] ?? ''));
                $aLong = trim((string) ($a['long_description'] ?? ''));
                $aLinkedin = trim((string) ($a['linkedin_url'] ?? ''));
                $aUrl = app_author_url($a['slug']);
                if ($aLong !== '' && mb_strlen($aLong) > 160) {
                    $aLongExcerpt = mb_substr($aLong, 0, 157) . '…';
                } else {
                    $aLongExcerpt = $aLong;
                }
            ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <article class="author-directory-card">
                    <a href="<?= e($aUrl) ?>" class="author-directory-card__main">
                        <div class="author-directory-card__media">
                            <?php if ($aImg): ?>
                            <img src="<?= e($aImg) ?>" alt="<?= e($a['name']) ?>" width="88" height="88" loading="lazy" />
                            <?php else: ?>
                            <div class="author-directory-card__placeholder"><span class="material-icons">person</span></div>
                            <?php endif; ?>
                        </div>
                        <div class="author-directory-card__content">
                            <h2 class="author-directory-card__name"><?= e($a['name']) ?></h2>
                            <?php if ($aShort !== ''): ?>
                            <p class="author-directory-card__short"><?= e($aShort) ?></p>
                            <?php endif; ?>
                            <?php if ($aLongExcerpt !== ''): ?>
                            <p class="author-directory-card__long"><?= e($aLongExcerpt) ?></p>
                            <?php endif; ?>
                            <span class="author-directory-card__cta">View profile →</span>
                        </div>
                    </a>
                    <?php if ($aLinkedin !== ''): ?>
                    <a href="<?= e($aLinkedin) ?>" class="author-directory-card__linkedin" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn — <?= e($a['name']) ?>" title="LinkedIn">
                        <?php require __DIR__ . '/../includes/partials/linkedin-icon.php'; ?>
                    </a>
                    <?php endif; ?>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php
    require __DIR__ . '/../includes/footer.php';
    require __DIR__ . '/../includes/layout-end.php';
    exit;
}

/* ─── Single author: /author/{slug} ─── */
$doc = db()->selectCollection(COL_AUTHORS)->findOne(['slug' => $slug]);
if (!$doc) {
    http_response_code(404);
    echo 'Author not found';
    exit;
}

$author = map_author_document((array) $doc);
$authorImg = !empty($author['profile_image']) ? media_url($author['profile_image']) : '';
$shortDesc = trim((string) ($author['short_description'] ?? ''));
$longDesc = trim((string) ($author['long_description'] ?? ''));
$linkedin = trim((string) ($author['linkedin_url'] ?? ''));

$postsCol = db()->selectCollection(COL_POSTS);
$authorPosts = [];
foreach ($postsCol->find(['status' => 'enabled'], ['sort' => ['createdDate' => -1]]) as $d) {
    $post = map_blog_document((array) $d);
    $match = ((int) ($post['author_id'] ?? 0) === (int) $author['id'])
        || (strcasecmp(trim($post['authorName'] ?? ''), $author['name']) === 0);
    if ($match) {
        $authorPosts[] = $post;
    }
}

$initialPostCount = 6;
$loadMoreBatch = 4;
$totalPosts = count($authorPosts);

$pageTitle = trim((string) ($author['meta_title'] ?? '')) ?: ($author['name'] . ' | Author');
$pageDescription = trim((string) ($author['meta_description'] ?? '')) ?: strip_html_tags($shortDesc ?: mb_substr($longDesc, 0, 160));
$canonical = 'https://sisgain.ae/blogs/author/' . $author['slug'] . '/';

ob_start();
require __DIR__ . '/../includes/seo-author.php';
$extraHead = ob_get_clean();

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
$url = "authors";
?>

<section class="author-page-banner">
    <div class="author-page-banner__bg"></div>
    <div class="container author-page-banner__inner">
        <div class="author-page-banner__layout">
            <div class="author-page-banner__media">
                <?php if ($authorImg): ?>
                <img class="author-page-banner__photo" src="<?= e($authorImg) ?>" alt="<?= e($author['name']) ?>" width="160" height="160" style="border-radius: 50%!important;" />
                <?php else: ?>
                <div class="author-page-banner__photo author-page-banner__photo--placeholder">
                    <span class="material-icons">person</span>
                </div>
                <?php endif; ?>
            </div>
            <div class="author-page-banner__info">
                <h1 class="author-page-banner__name"><?= e($author['name']) ?></h1>
                <?php if ($shortDesc !== ''): ?>
                <p class="author-page-banner__role"><?= e($shortDesc) ?></p>
                <?php endif; ?>
                <div class="author-page-banner__actions">
                    <?php if ($linkedin !== ''): ?>
                    <a href="<?= e($linkedin) ?>" class="author-page-banner__linkedin" target="_blank" rel="noopener noreferrer">
                        <?php require __DIR__ . '/../includes/partials/linkedin-icon.php'; ?>
                        <span>LinkedIn Profile</span>
                    </a>
                    <?php endif; ?>
                </div>
                <nav class="author-page-banner__crumbs" aria-label="Breadcrumb">
                    <a href="https://sisgain.ae">Home</a>
                    <span aria-hidden="true">/</span>
                    <a href="<?= e(BASE_PATH) ?>/">Blogs</a>
                    <span aria-hidden="true">/</span>
                    <a href="<?= e(app_authors_list_url()) ?>">Authors</a>
                    <span aria-hidden="true">/</span>
                    <span><?= e($author['name']) ?></span>
                </nav>
            </div>
        </div>
    </div>
</section>

<div class="container author-page-body publicBlog">
    <?php if ($longDesc !== ''): ?>
    <section class="author-page-about">
        <h2 class="author-page-about__title">About</h2>
        <div class="author-page-about__text"><?= nl2br(e($longDesc)) ?></div>
    </section>
    <?php elseif ($shortDesc !== ''): ?>
    <section class="author-page-about">
        <h2 class="author-page-about__title">About</h2>
        <div class="author-page-about__text"><?= nl2br(e($shortDesc)) ?></div>
    </section>
    <?php endif; ?>

    <?php if ($authorPosts): ?>
    <section class="author-posts-section">
        <h2 class="author-posts-section__title">Articles by <?= e($author['name']) ?></h2>
        <p class="author-posts-section__count"><?= $totalPosts ?> post<?= $totalPosts === 1 ? '' : 's' ?></p>
        <div class="row" id="author-posts-grid">
            <?php foreach ($authorPosts as $i => $post):
                $index = $i;
                $initialVisible = $initialPostCount;
                require __DIR__ . '/../includes/partials/author-post-card.php';
            endforeach; ?>
        </div>
        <?php if ($totalPosts > $initialPostCount): ?>
        <div class="author-posts-load-wrap text-center mt-2">
            <button type="button" class="btn btn-primary author-posts-load-more" id="author-posts-load-more">
                Show more
            </button>
        </div>
        <?php endif; ?>
    </section>
    <?php else: ?>
    <p class="author-page-empty text-muted">No published posts yet for this author.</p>
    <?php endif; ?>
</div>

<?php if ($totalPosts > $initialPostCount): ?>
<script>
window.AUTHOR_POSTS_INITIAL = <?= (int) $initialPostCount ?>;
window.AUTHOR_POSTS_BATCH = <?= (int) $loadMoreBatch ?>;
window.AUTHOR_POSTS_TOTAL = <?= (int) $totalPosts ?>;
</script>
<script src="<?= e(BASE_PATH) ?>/js/author-posts.js"></script>
<?php endif; ?>

<?php
require __DIR__ . '/../includes/footer.php';
require __DIR__ . '/../includes/layout-end.php';
