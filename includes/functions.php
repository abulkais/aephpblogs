<?php
/**
 * Shared helper functions
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Rewrite relative assets/ paths for blog pages (included from site root). */
function rewrite_site_asset_paths(string $html): string
{
    if ($html === '') {
        return '';
    }
    $base = rtrim(SITE_PUBLIC_URL, '/') . '/';
    $pairs = [
        'src="assets/' => 'src="' . $base . 'assets/',
        "src='assets/" => "src='" . $base . 'assets/',
        'href="assets/' => 'href="' . $base . 'assets/',
        "href='assets/" => "href='" . $base . 'assets/',
        'data-src="assets/' => 'data-src="' . $base . 'assets/',
        "data-src='assets/" => "data-src='" . $base . 'assets/',
        'action="webMailer"' => 'action="' . e(BASE_PATH) . '/webMailer.php"',
    ];
    return str_replace(array_keys($pairs), array_values($pairs), $html);
}

function strip_html_tags(string $html): string
{
    return trim(strip_tags($html));
}

function format_blog_date(?string $dateString, string $format = 'd MMM yyyy'): string
{
    if (!$dateString) {
        return 'Date unavailable';
    }
    $ts = strtotime($dateString);
    if ($ts === false) {
        return 'Invalid date';
    }
    // Match date-fns style for common format
    if ($format === 'd MMM yyyy') {
        return date('j M Y', $ts);
    }
    if ($format === 'd MMM yyyy / h:i a') {
        return date('j M Y / g:i a', $ts);
    }
    return date($format, $ts);
}

function generate_slug(string $title): string
{
    $slug = strtolower($title);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

function json_response(mixed $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function text_response(string $message, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: text/plain; charset=utf-8');
    echo $message;
    exit;
}

/**
 * Normalize date values to ISO-8601 string for API.
 *
 * MySQL returns strings like `YYYY-MM-DD HH:MM:SS` (or `YYYY-MM-DDTHH:MM:SSZ`),
 * so we convert them into the format React expects.
 */
function normalize_date(mixed $value): ?string
{
    if ($value === null) {
        return null;
    }

    if ($value instanceof DateTimeInterface) {
        // Force UTC formatting with `Z`.
        $dt = DateTimeImmutable::createFromInterface($value)->setTimezone(new DateTimeZone('UTC'));
        return $dt->format('Y-m-d\TH:i:s.v\Z');
    }

    $s = trim((string) $value);
    if ($s === '') {
        return null;
    }

    try {
        $dt = new DateTimeImmutable($s, new DateTimeZone('UTC'));
        return $dt->format('Y-m-d\TH:i:s.v\Z');
    } catch (Throwable) {
        // Fallback: return original string.
        return $s;
    }
}

/** Next numeric id for a collection (MySQL-compatible `id` field) */
function next_id(string $collection): int
{
    require_once __DIR__ . '/../config/database.php';
    $last = db()->selectCollection($collection)->findOne(
        [],
        ['sort' => ['id' => -1], 'projection' => ['id' => 1]]
    );
    return (int) (($last['id'] ?? 0) + 1);
}

function map_category_document(array $doc): array
{
    return [
        'id' => (int) ($doc['id'] ?? 0),
        'name' => $doc['name'] ?? '',
        'slug' => $doc['slug'] ?? generate_slug($doc['name'] ?? ''),
        'createdDate' => normalize_date($doc['created_at'] ?? null),
    ];
}

function map_author_document(array $doc): array
{
    return [
        'id' => (int) ($doc['id'] ?? 0),
        'name' => $doc['name'] ?? '',
        'slug' => $doc['slug'] ?? '',
        'short_description' => $doc['short_description'] ?? '',
        'long_description' => $doc['long_description'] ?? '',
        'linkedin_url' => $doc['linkedin_url'] ?? '',
        'profile_image' => $doc['profile_image'] ?? '',
        'meta_title' => $doc['meta_title'] ?? '',
        'meta_description' => $doc['meta_description'] ?? '',
        'og_image' => $doc['og_image'] ?? '',
        'schema_markup' => $doc['schema_markup'] ?? '',
        'createdDate' => normalize_date($doc['created_at'] ?? null),
    ];
}

/** Attach author fields to a post array (from author_id join or legacy columns). */
function enrich_post_with_author(array $post): array
{
    $authorId = isset($post['author_id']) && $post['author_id'] !== '' && $post['author_id'] !== null
        ? (int) $post['author_id']
        : 0;

    if ($authorId > 0) {
        $author = db()->selectCollection(COL_AUTHORS)->findOne(['id' => $authorId]);
        if ($author) {
            $a = map_author_document((array) $author);
            $post['author_id'] = $authorId;
            $post['author_slug'] = $a['slug'];
            if (trim((string) ($post['authorName'] ?? '')) === '') {
                $post['authorName'] = $a['name'];
            }
            if (trim((string) ($post['authorImg'] ?? '')) === '') {
                $post['authorImg'] = $a['profile_image'] ?? '';
            }
            if (trim((string) ($post['author_short_description'] ?? '')) === '') {
                $post['author_short_description'] = $a['short_description'];
            }
            if (trim((string) ($post['author_long_description'] ?? '')) === '') {
                $post['author_long_description'] = $a['long_description'];
            }
            if (trim((string) ($post['author_linkedin_url'] ?? '')) === '') {
                $post['author_linkedin_url'] = $a['linkedin_url'];
            }
        }
    } elseif (trim((string) ($post['authorName'] ?? '')) !== '') {
        $byName = db()->selectCollection(COL_AUTHORS)->findOne([
            'name' => ['$regex' => '^' . preg_quote(trim($post['authorName']), '/') . '$', '$options' => 'i'],
        ]);
        if ($byName) {
            $a = map_author_document((array) $byName);
            $post['author_slug'] = $a['slug'];
            if (trim((string) ($post['author_short_description'] ?? '')) === '') {
                $post['author_short_description'] = $a['short_description'];
            }
            if (trim((string) ($post['author_long_description'] ?? '')) === '') {
                $post['author_long_description'] = $a['long_description'];
            }
            if (trim((string) ($post['author_linkedin_url'] ?? '')) === '') {
                $post['author_linkedin_url'] = $a['linkedin_url'];
            }
            if (trim((string) ($post['authorImg'] ?? '')) === '') {
                $post['authorImg'] = $a['profile_image'] ?? '';
            }
        }
    }

    if (empty($post['authorName'])) {
        $post['authorName'] = $post['authorName'] ?? 'Author';
    }

    return $post;
}

function map_blog_document(array $doc): array
{
    $categoryId = $doc['category_id'] ?? null;
    if (is_numeric($categoryId)) {
        $categoryId = (int) $categoryId;
    }

    $faqs = $doc['faqs'] ?? null;
    if (is_array($faqs)) {
        $faqs = json_encode($faqs, JSON_UNESCAPED_UNICODE);
    }

    $post = [
        'id' => (int) ($doc['id'] ?? 0),
        'title' => $doc['title'] ?? '',
        'slug' => $doc['slug'] ?? ($doc['url'] ?? ''),
        'url' => $doc['url'] ?? ($doc['slug'] ?? ''),
        'keywords' => $doc['keywords'] ?? '',
        'description' => $doc['description'] ?? '',
        'content' => $doc['content'] ?? '',
        'banner_image' => $doc['banner_image'] ?? '',
        'authorImg' => $doc['authorImg'] ?? '',
        'authorName' => $doc['authorName'] ?? '',
        'author_id' => isset($doc['author_id']) && $doc['author_id'] !== '' && $doc['author_id'] !== null
            ? (int) $doc['author_id']
            : null,
        'author_short_description' => $doc['author_short_description'] ?? null,
        'author_long_description' => $doc['author_long_description'] ?? null,
        'author_linkedin_url' => $doc['author_linkedin_url'] ?? null,
        'category_id' => $categoryId,
        'status' => $doc['status'] ?? 'enabled',
        'createdDate' => normalize_date($doc['createdDate'] ?? $doc['created_at'] ?? null),
        'faqs' => $faqs,
    ];

    return enrich_post_with_author($post);
}

function map_body_image_document(array $doc): array
{
    return [
        'id' => (int) ($doc['id'] ?? 0),
        'image_path' => $doc['image_path'] ?? '',
        'created_at' => normalize_date($doc['created_at'] ?? null),
    ];
}

function upload_url(string $path): string
{
    return media_url($path);
}

/** URL-encode each path segment (handles spaces in filenames). */
function encode_url_path(string $path): string
{
    $parts = array_filter(explode('/', trim($path, '/')), static fn (string $p): bool => $p !== '');
    if ($parts === []) {
        return '';
    }
    return '/' . implode('/', array_map('rawurlencode', $parts));
}

/**
 * Banner / author / upload paths: local file if present, else legacy CDN (blogbackend).
 */
function media_url(string $path): string
{
    if ($path === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    $rel = encode_url_path($path);
    $localFile = APP_ROOT . str_replace('/', DIRECTORY_SEPARATOR, $rel);
    if (is_file($localFile)) {
        return BASE_URL . $rel;
    }
    $mediaBase = getenv('MEDIA_BASE_URL') ?: 'https://blogbackend.sisgain.com';
    return rtrim($mediaBase, '/') . $rel;
}

/** Public post URL within this PHP app (e.g. /sisgainae/blogs/my-slug). */
function app_blog_url(string $slug): string
{
    return BASE_PATH . encode_url_path($slug);
}

/** Category archive URL (e.g. /sisgainae/blogs/category/my-cat). */
function app_category_url(string $slug): string
{
    return BASE_PATH . '/category' . encode_url_path($slug);
}

/** Author profile URL (e.g. /blogs/author/john-doe). */
function app_author_url(string $slug): string
{
    return BASE_PATH . '/author/' . rawurlencode($slug);
}

/** All authors directory (e.g. /blogs/author). */
function app_authors_list_url(): string
{
    return BASE_PATH . '/author';
}

/** Excerpt for cards (meta description or stripped content). */
function post_card_excerpt(array $post, int $maxLen = 140): string
{
    $desc = trim((string) ($post['description'] ?? ''));
    if ($desc !== '') {
        return mb_strlen($desc) > $maxLen ? mb_substr($desc, 0, $maxLen) . '…' : $desc;
    }
    $text = strip_html_tags((string) ($post['content'] ?? ''));
    return mb_strlen($text) > $maxLen ? mb_substr($text, 0, $maxLen) . '…' : $text;
}

function public_blog_url(string $slug): string
{
    return SITE_PUBLIC_URL . BLOG_PUBLIC_PATH . encode_url_path($slug);
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION[CSRF_KEY])) {
        $_SESSION[CSRF_KEY] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_KEY];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    return is_string($token) && isset($_SESSION[CSRF_KEY]) && hash_equals($_SESSION[CSRF_KEY], $token);
}

function sanitize_string(?string $value): string
{
    return trim(strip_tags((string) $value));
}

function require_admin(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name(SESSION_NAME);
        session_start();
    }
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: ' . BASE_PATH . '/blogs-admin');
        exit;
    }
}

function is_admin_logged_in(): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name(SESSION_NAME);
        session_start();
    }
    return !empty($_SESSION['admin_logged_in']);
}

function process_content_headings(string $html): array
{
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();

    $headings = [];
    foreach (['h2', 'h3', 'h4'] as $tag) {
        $nodes = $dom->getElementsByTagName($tag);
        $index = 0;
        foreach ($nodes as $el) {
            $text = trim($el->textContent);
            $id = $tag . '-' . $index . '-' . preg_replace('/\s+/', '-', strtolower($text));
            $el->setAttribute('id', $id);
            $headings[] = ['id' => $id, 'text' => $text, 'level' => $tag];
            $index++;
        }
    }

    $body = $dom->saveHTML();
    $body = preg_replace('/^<\?xml encoding="utf-8" \?>/', '', $body) ?? $body;

    return ['content' => $body, 'headings' => $headings];
}

/** True when the request includes a successfully uploaded file field. */
function has_uploaded_file(array $file): bool
{
    return ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK
        && !empty($file['tmp_name'])
        && is_uploaded_file($file['tmp_name']);
}

function validate_webp_upload(array $file, string $fieldName = 'file'): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return "Upload failed for {$fieldName}.";
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if ($mime !== 'image/webp') {
        return 'Please upload a valid Webp image.';
    }
    return null;
}

function save_upload(array $file, string $subdir, string $urlPrefix): string
{
    $dir = APP_ROOT . '/' . trim($subdir, '/');
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $name = bin2hex(random_bytes(8)) . '_' . time() . '.webp';
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Failed to save uploaded file.');
    }
    return rtrim($urlPrefix, '/') . '/' . $name;
}
