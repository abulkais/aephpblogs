<?php
/**
 * Blog card for author page grid.
 *
 * @var array<string, mixed> $post
 * @var int $index 0-based position in list
 * @var int $initialVisible  how many show without "load more"
 */
$index = $index ?? 0;
$initialVisible = $initialVisible ?? 6;
$hiddenClass = $index >= $initialVisible ? ' author-post-item--hidden' : '';
$banner = media_url($post['banner_image'] ?? '');
$excerpt = post_card_excerpt($post);
?>
<div class="col-sm-6 col-lg-4 mb-4 author-post-item<?= $hiddenClass ?>" data-index="<?= (int) $index ?>">
    <article class="author-blog-card">
        <a href="<?= e(app_blog_url($post['slug'])) ?>" class="author-blog-card__link">
            <div class="author-blog-card__image">
                <?php if ($banner): ?>
                <img src="<?= e($banner) ?>" alt="<?= e($post['title']) ?>" loading="lazy" decoding="async" />
                <?php else: ?>
                <div class="author-blog-card__image-placeholder"><span class="material-icons">article</span></div>
                <?php endif; ?>
            </div>
            <div class="author-blog-card__body">
                <h3 class="author-blog-card__title"><?= e($post['title']) ?></h3>
                <?php if ($excerpt !== ''): ?>
                <p class="author-blog-card__desc"><?= e($excerpt) ?></p>
                <?php endif; ?>
                <p class="author-blog-card__meta">
                    <span class="material-icons" aria-hidden="true">event</span>
                    <?= e(format_blog_date($post['createdDate'])) ?>
                    <span class="author-blog-card__read">Read more</span>
                </p>
            </div>
        </a>
    </article>
</div>
