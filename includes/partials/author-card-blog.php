<?php
/**
 * Author block on blog single post.
 *
 * @var array<string, mixed> $post  Enriched post from map_blog_document()
 */
$authorSlug = $post['author_slug'] ?? '';
$authorPageUrl = $authorSlug !== '' ? app_author_url($authorSlug) : '';
$authorImgUrl = !empty($post['authorImg']) ? media_url($post['authorImg']) : '';
$authorName = trim((string) ($post['authorName'] ?? ''));
if ($authorName === '') {
    $authorName = 'Author';
}
$shortDesc = trim((string) ($post['author_short_description'] ?? ''));
$linkedin = trim((string) ($post['author_linkedin_url'] ?? ''));
$publishedDate = format_blog_date($post['createdDate'] ?? null, 'd M Y');
?>
<div class="author-profile-card author-profile-card--post">
    <!-- <p class="author-profile-label">THE AUTHOR</p> -->
    <div class="author-profile-layout">
        <div class="author-profile-media">
            <?php if ($authorImgUrl): ?>
                <?php if ($authorPageUrl): ?>
                <a href="<?= e($authorPageUrl) ?>" class="author-profile-photo-link" title="<?= e($authorName) ?>">
                    <img class="author-profile-photo" src="<?= e($authorImgUrl) ?>" alt="<?= e($authorName) ?>" width="120" height="120" />
                </a>
                <?php else: ?>
                <img class="author-profile-photo" src="<?= e($authorImgUrl) ?>" alt="<?= e($authorName) ?>" width="120" height="120" />
                <?php endif; ?>
            <?php else: ?>
                <div class="author-profile-photo author-profile-photo--placeholder" aria-hidden="true">
                    <span class="material-icons">person</span>
                </div>
            <?php endif; ?>
        </div>
        <div class="author-profile-content">
            <div class="author-profile-header">
                <?php if ($authorPageUrl): ?>
                <h2 class="author-profile-name"><a href="<?= e($authorPageUrl) ?>"><?= e($authorName) ?></a></h2>
                <?php else: ?>
                <h2 class="author-profile-name"><?= e($authorName) ?></h2>
                <?php endif; ?>
                <?php if ($linkedin !== ''): ?>
                <a href="<?= e($linkedin) ?>" class="author-linkedin-inline" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn — <?= e($authorName) ?>">
                    <?php require __DIR__ . '/linkedin-icon.php'; ?>
                </a>
                <?php endif; ?>
            </div>
            <?php if ($shortDesc !== ''): ?>
            <p class="author-profile-role"><?= e($shortDesc) ?></p>
            <?php endif; ?>
            <p class="author-profile-meta">
                <span class="material-icons author-profile-meta__icon" aria-hidden="true">event</span>
                <time datetime="<?= e($post['createdDate'] ?? '') ?>">Published <?= e($publishedDate) ?></time>
            </p>
           
            
            <?php if ($authorPageUrl): ?>
            <a href="<?= e($authorPageUrl) ?>" class="author-profile-more">View full profile</a>
            <?php endif; ?>
          
        </div>
    </div>
</div>
