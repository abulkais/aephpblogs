<?php
/**
 * Blog post author picker — only dropdown is editable; preview + hidden fields for API.
 *
 * @var array<int, array<string, mixed>> $authors
 * @var array<string, mixed>|null $post  Current post when editing (optional)
 */
$post = $post ?? null;
$selectedId = (int) ($post['author_id'] ?? 0);
?>
<div class="admin-author-panel">
    <h5 class="admin-author-panel__title">Author</h5>
    <p class="admin-author-panel__hint">
        Select an author for this post. To add or edit authors, go to
        <a href="<?= e(BASE_PATH) ?>/admin/authors">Authors</a>.
    </p>
    <div class="form-group mb-0">
        <label for="author_select">Select author <span class="text-danger">*</span></label>
        <select class="form-control" id="author_select" name="author_id" required>
            <option value="">— Choose author —</option>
            <?php foreach ($authors as $auth): ?>
                <option value="<?= (int) $auth['id'] ?>" <?= $selectedId === (int) $auth['id'] ? 'selected' : '' ?>>
                    <?= e($auth['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div id="author_post_preview" class="admin-author-preview admin-author-preview--empty" aria-live="polite">
        Select an author to see preview
    </div>
    <input type="hidden" name="authorName" id="hid_authorName" value="<?= e($post['authorName'] ?? '') ?>" />
    <input type="hidden" name="author_short_description" id="hid_author_short" value="<?= e($post['author_short_description'] ?? '') ?>" />
    <input type="hidden" name="author_long_description" id="hid_author_long" value="<?= e($post['author_long_description'] ?? '') ?>" />
    <input type="hidden" name="author_linkedin_url" id="hid_author_linkedin" value="<?= e($post['author_linkedin_url'] ?? '') ?>" />
    <input type="hidden" name="authorImg" id="hid_authorImg" value="<?= e($post['authorImg'] ?? '') ?>" />
</div>
