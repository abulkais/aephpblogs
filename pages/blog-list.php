<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'SISGAIN Blog | Technology, AI & Digital Insights';
$canonical = SITE_PUBLIC_URL . BLOG_PUBLIC_PATH;

$postsCol = db()->selectCollection(COL_POSTS);
$allPosts = [];
foreach ($postsCol->find(['status' => 'enabled'], ['sort' => ['createdDate' => -1]]) as $doc) {
    $allPosts[] = map_blog_document((array) $doc);
}

$visibleCount = 4;
$displayedPosts = array_slice($allPosts, 0, $visibleCount);

$extraHead = '
<meta name="description" content="Get actionable insights on AI, app development, IT Solutions, digital transformation, and business innovation.">
<meta name="author" content="SISGAIN">
<meta property="og:title" content="SISGAIN Blog | Technology, AI & Digital Insights">
<meta property="og:type" content="blogs" >
<meta property="og:description"  content="Get actionable insights on AI, app development, IT Solutions, digital transformation, and business innovation.">
<meta property="og:url" content="' . e($canonical) . '/'.'/" >
<meta property="og:image" content="https://sisgain.ae/blogs/sisgain-blogs.webp">';


$extraHead .= '
<meta name="description" content="Get actionable insights on AI, app development, IT Solutions, digital transformation, and business innovation.">
<meta name="robots" content="index,follow" >
<meta name="theme-color" content="#ffffff" >
<meta property="og:site_name" content="SISGAIN" >
<meta property="og:image:alt" content="SISGAIN Blog">
<meta name="twitter:card" content="summary_large_image" >
<meta name="twitter:title" content="SISGAIN Blog | Technology, AI & Digital Insights" >
<meta name="twitter:description"  content="Get actionable insights on AI, app development, IT Solutions, digital transformation, and business innovation." >
<meta name="twitter:image" content="https://sisgain.ae/blogs/sisgain-blogs.webp" >
<meta name="twitter:image:alt" content="SISGAIN Blog" >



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


<script type="application/ld+json">
{
"@context": "https://schema.org",
"@type": "Blog",
"@id": "https://sisgain.ae/blogs/#blog",
"name": "SISGAIN Blogs",
"url": "https://sisgain.ae/blogs/",
"description": "Latest insights on AI, software and app technologies, software development, cloud computing, cybersecurity, digital transformation, and enterprise solutions.",
"publisher": {
"@type": "Organization",
"@id": "https://sisgain.ae/#organization",
"name": "SISGAIN Technologies",
"url": "https://sisgain.ae/"
}
}
</script>
<script type="application/ld+json">
{
"@context": "https://schema.org",
"@type": "BreadcrumbList",
"@id": "https://sisgain.ae/blogs/#breadcrumb",
"itemListElement": [
{
"@type": "ListItem",
"position": 1,
"name": "Home",
"item": "https://sisgain.ae/"
},
{
"@type": "ListItem",
"position": 2,
"name": "Blogs",
"item": "https://sisgain.ae/blogs/"
}
]
}
</script>

';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
?>
<section class="blog_banner">
    <div class="container">
        <h1>Get Some Innovative Insights </h1>
        <span class="breadcrumbs">
            <a class="mr-2" href="https://sisgain.ae/"><span class="material-icons blog-meta-icon" style="font-size:18px;vertical-align:middle">home</span></a>
            /<a class="ml-2" href="<?= e(BASE_PATH) ?>"> Blogs</a>
        </span>
    </div>
</section>
<section class="blogList">
    <div class="container mt-4">
        <?php if (empty($allPosts)): ?>
            <p>No posts available</p>
        <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div id="blog-list-main">
                <?php foreach ($displayedPosts as $post): ?>
                <a href="<?= e(app_blog_url($post['slug'])) ?>">
                    <div class="row blogListBox">
                        <div class="col-lg-6">
                            <div class="blogListImg">
                                <img src="<?= e(media_url($post['banner_image'])) ?>" alt="<?= e($post['title']) ?>" />
                            </div>
                            <div class="blog_author">
                                <div class="blog_author_i_n flex-fill d-inline-flex align-items-center">
                                    <img src="<?= e(media_url($post['authorImg'])) ?>" alt="<?= e($post['title']) ?>" onerror="this.style.display='none'" />
                                    <span><?= e($post['authorName']) ?></span>
                                </div>
                                <div class="blog_date">
                                    <?= e(format_blog_date($post['createdDate'])) ?> | <span>Read More</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <h2><?= e($post['title']) ?></h2>
                            <p><?= e(strip_html_tags($post['content'])) ?></p>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
                </div>
                <?php if (count($allPosts) > $visibleCount): ?>
                <div id="load-more-wrap" class="blog-load-more-wrap">
                    <button type="button" class="btn btn-primary btn-load-more-blogs" id="load-more-blogs">Load More</button>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-4">
                <section class="trending_sec">
                    <div class="form-group position-relative trending_search">
                        <input type="search" id="blog-search" class="form-control rounded-pill" placeholder="Search By Keyword" />
                        <button type="button" class="search-btn border-0 bg-transparent" aria-label="Search">
                            <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" viewBox="0 0 36 36" fill="none"><path d="M16.5 28.5C23.1274 28.5 28.5 23.1274 28.5 16.5C28.5 9.87258 23.1274 4.5 16.5 4.5C9.87258 4.5 4.5 9.87258 4.5 16.5C4.5 23.1274 9.87258 28.5 16.5 28.5Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path><path d="M31.5 31.5L24.975 24.975" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                        </button>
                    </div>
                    <h3>Recent Posts</h3>
                    <span class="footer_sep2"></span>
                    <div class="filtered_posts" id="trending-posts">
                        <?php foreach (array_slice($allPosts, 0, 50) as $post): ?>
                        <div class="trending_div" data-title="<?= e(strtolower($post['title'])) ?>">
                            <a href="<?= e(app_blog_url($post['slug'])) ?>">
                                <h4><?= e($post['title']) ?></h4>
                                <p><?= e(strip_html_tags($post['content'])) ?></p>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
<script>
    <?php
$lightPosts = array_map(function ($post) {
    return [
        'slug' => $post['slug'],
        'title' => $post['title'],
        'banner_image' => media_url($post['banner_image']),
        'authorImg' => media_url($post['authorImg']),
        'authorName' => $post['authorName'],
        'createdDate' => format_blog_date($post['createdDate']),
        'content' => mb_substr(strip_html_tags($post['content']), 0, 180),
    ];
}, $allPosts);
?>
window.BLOG_POSTS = <?= json_encode($lightPosts, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
window.BLOG_SHOWN = <?= (int) $visibleCount ?>;
window.BASE_PATH = <?= json_encode(BASE_PATH) ?>;
</script>

<script src="<?= e(BASE_PATH) ?>/js/blog-list.js"></script>

<script>
if (
    window.location.hash === '#/admin/bodyimage' ||
    window.location.href.includes('#/admin/bodyimage')
) {
    window.location.replace('https://sisgain.ae/404');
}
</script>
<?php
require __DIR__ . '/../includes/footer.php';
require __DIR__ . '/../includes/layout-end.php';
