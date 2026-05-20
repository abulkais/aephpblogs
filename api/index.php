<?php
/**
 * REST API router – matches existing React backend endpoints
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

use MongoDB\BSON\UTCDateTime;

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'POST' && !empty($_POST['_method'])) {
    $method = strtoupper((string) $_POST['_method']);
}
$uri = $_SERVER['REQUEST_URI'] ?? '';
$path = parse_url($uri, PHP_URL_PATH);
$base = rtrim(BASE_PATH . '/api', '/');
$route = trim(preg_replace('#^' . preg_quote($base, '#') . '#', '', $path), '/');
$segments = $route !== '' ? explode('/', $route) : [];

$inputJson = json_decode(file_get_contents('php://input') ?: '{}', true) ?? [];
$postsCol = db()->selectCollection(COL_POSTS);
$catCol = db()->selectCollection(COL_CATEGORIES);
$bodyCol = db()->selectCollection(COL_BODY_IMAGES);
$usersCol = db()->selectCollection(COL_USERS);

// POST /api/login
if ($method === 'POST' && ($segments[0] ?? '') === 'login') {
    $email = sanitize_string($_POST['email'] ?? ($inputJson['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? ($inputJson['password'] ?? ''));
    if ($email === '' || $password === '') {
        json_response(['error' => 'Email and password required'], 400);
    }
    if (admin_login($email, $password)) {
        text_response('Login successful');
    }
    json_response(['error' => 'Invalid credentials'], 401);
}

// GET /api/posts
if ($method === 'GET' && ($segments[0] ?? '') === 'posts' && !isset($segments[1])) {
    $filter = [];
    $categorySlug = $_GET['categorySlug'] ?? null;
    if ($categorySlug) {
        $cat = $catCol->findOne(['slug' => $categorySlug]);
        if (!$cat) {
            json_response([]);
        }
        $filter['category_id'] = (int) $cat['id'];
        $filter['status'] = 'enabled';
    }
    $out = [];
    foreach ($postsCol->find($filter, ['sort' => ['createdDate' => -1]]) as $doc) {
        $out[] = map_blog_document((array) $doc);
    }
    json_response($out);
}

// GET /api/post/{slug}
if ($method === 'GET' && ($segments[0] ?? '') === 'post' && isset($segments[1]) && ($segments[2] ?? '') !== 'check') {
    $slug = $segments[1];
    $doc = $postsCol->findOne(['$or' => [['slug' => $slug], ['url' => $slug]]]);
    if (!$doc) {
        json_response(['error' => 'Not found'], 404);
    }
    json_response(map_blog_document((array) $doc));
}

// GET /api/post/check/{url}
if ($method === 'GET' && ($segments[0] ?? '') === 'post' && ($segments[1] ?? '') === 'check' && isset($segments[2])) {
    $url = $segments[2];
    $exists = $postsCol->findOne(['$or' => [['url' => $url], ['slug' => $url]]]);
    if ($exists) {
        json_response(['exists' => true], 409);
    }
    json_response(['exists' => false], 200);
}

// POST /api/posts
if ($method === 'POST' && ($segments[0] ?? '') === 'posts' && !isset($segments[1])) {
    $data = array_merge($_POST, $inputJson);
    $url = sanitize_string($data['url'] ?? '');
    if ($postsCol->findOne(['$or' => [['url' => $url], ['slug' => $url]]])) {
        json_response(['error' => 'Post with this URL already exists'], 409);
    }
    $doc = [
        'id' => next_id(COL_POSTS),
        'keywords' => sanitize_string($data['keywords'] ?? ''),
        'title' => sanitize_string($data['title'] ?? ''),
        'description' => sanitize_string($data['description'] ?? ''),
        'banner_image' => $data['bannerImage'] ?? $data['banner_image'] ?? '',
        'url' => $url,
        'slug' => $url,
        'authorName' => sanitize_string($data['authorName'] ?? ''),
        'authorImg' => $data['authorImg'] ?? '',
        'content' => $data['content'] ?? '',
        'category_id' => (int) ($data['category'] ?? $data['category_id'] ?? 0),
        'status' => 'enabled',
        'createdDate' => new UTCDateTime(),
        'faqs' => $data['faqs'] ?? null,
    ];
    $postsCol->insertOne($doc);
    json_response(['success' => true], 201);
}

// PUT /api/posts/{slug}
if ($method === 'PUT' && ($segments[0] ?? '') === 'posts' && isset($segments[1]) && ($segments[2] ?? '') !== 'toggle-status') {
    $slug = $segments[1];
    $raw = file_get_contents('php://input');
    $putData = json_decode($raw, true);
    if (!is_array($putData)) {
        parse_str($raw, $putData);
    }
    $data = array_merge($_POST, $inputJson, $putData ?: []);
    $update = [
        'title' => sanitize_string($data['title'] ?? ''),
        'keywords' => sanitize_string($data['keywords'] ?? ''),
        'description' => sanitize_string($data['description'] ?? ''),
        'content' => $data['content'] ?? '',
        'url' => sanitize_string($data['url'] ?? ''),
        'slug' => sanitize_string($data['url'] ?? ''),
        'faqs' => $data['faqs'] ?? null,
    ];
    if (!empty($data['bannerImage'])) {
        $update['banner_image'] = $data['bannerImage'];
    }
    $result = $postsCol->updateOne(
        ['$or' => [['slug' => $slug], ['url' => $slug]]],
        ['$set' => $update]
    );
    if ($result->getMatchedCount() === 0) {
        json_response(['error' => 'Not found'], 404);
    }
    json_response(['success' => true]);
}

// PUT /api/posts/{slug}/toggle-status
if ($method === 'PUT' && ($segments[0] ?? '') === 'posts' && isset($segments[1]) && ($segments[2] ?? '') === 'toggle-status') {
    $slug = $segments[1];
    $doc = $postsCol->findOne(['$or' => [['slug' => $slug], ['url' => $slug]]]);
    if (!$doc) {
        json_response(['error' => 'Not found'], 404);
    }
    $newStatus = (($doc['status'] ?? 'enabled') === 'enabled') ? 'disabled' : 'enabled';
    $postsCol->updateOne(['_id' => $doc['_id']], ['$set' => ['status' => $newStatus]]);
    json_response(['status' => $newStatus]);
}

// DELETE /api/posts/{slug}
if ($method === 'DELETE' && ($segments[0] ?? '') === 'posts' && isset($segments[1])) {
    $slug = $segments[1];
    $result = $postsCol->deleteOne(['$or' => [['slug' => $slug], ['url' => $slug]]]);
    if ($result->getDeletedCount() === 0) {
        json_response(['error' => 'Not found'], 404);
    }
    json_response(['success' => true]);
}

// GET /api/categories
if ($method === 'GET' && ($segments[0] ?? '') === 'categories') {
    $out = [];
    foreach ($catCol->find([], ['sort' => ['created_at' => -1]]) as $doc) {
        $out[] = map_category_document((array) $doc);
    }
    json_response($out);
}

// POST /api/categories
if ($method === 'POST' && ($segments[0] ?? '') === 'categories') {
    $name = sanitize_string($_POST['name'] ?? ($inputJson['name'] ?? ''));
    if ($name === '') {
        json_response(['error' => 'Name required'], 400);
    }
    if ($catCol->findOne(['name' => ['$regex' => '^' . preg_quote($name, '/') . '$', '$options' => 'i']])) {
        json_response(['error' => 'ER_DUP_ENTRY: Category name already exists'], 409);
    }
    $slug = generate_slug($name);
    $catCol->insertOne([
        'id' => next_id(COL_CATEGORIES),
        'name' => $name,
        'slug' => $slug,
        'created_at' => new UTCDateTime(),
    ]);
    json_response(['success' => true], 201);
}

// POST /api/upload (banner)
if ($method === 'POST' && ($segments[0] ?? '') === 'upload' && !isset($segments[1])) {
    if (empty($_FILES['bannerImage'])) {
        json_response(['error' => 'No file'], 400);
    }
    $err = validate_webp_upload($_FILES['bannerImage'], 'bannerImage');
    if ($err) {
        json_response(['error' => $err], 400);
    }
    $path = save_upload($_FILES['bannerImage'], UPLOAD_BANNER_DIR, '/uploads/banners');
    json_response(['imageUrl' => $path]);
}

// POST /api/upload/author
if ($method === 'POST' && ($segments[0] ?? '') === 'upload' && ($segments[1] ?? '') === 'author') {
    if (empty($_FILES['authorImg'])) {
        json_response(['error' => 'No file'], 400);
    }
    $err = validate_webp_upload($_FILES['authorImg'], 'authorImg');
    if ($err) {
        json_response(['error' => $err], 400);
    }
    $path = save_upload($_FILES['authorImg'], UPLOAD_AUTHOR_DIR, '/uploads/authors');
    json_response(['imageUrl' => $path]);
}

// POST /api/upload-image (body images)
if ($method === 'POST' && ($segments[0] ?? '') === 'upload-image') {
    if (empty($_FILES['bodyImages'])) {
        text_response('Please select an image first.', 400);
    }
    $err = validate_webp_upload($_FILES['bodyImages'], 'bodyImages');
    if ($err) {
        text_response($err, 400);
    }
    $path = save_upload($_FILES['bodyImages'], UPLOAD_BODY_DIR, '/' . UPLOAD_BODY_DIR);
    $bodyCol->insertOne([
        'id' => next_id(COL_BODY_IMAGES),
        'image_path' => $path,
        'created_at' => new UTCDateTime(),
    ]);
    json_response(['imageUrl' => $path]);
}

// GET /api/body_images
if ($method === 'GET' && ($segments[0] ?? '') === 'body_images') {
    $out = [];
    foreach ($bodyCol->find([], ['sort' => ['created_at' => -1]]) as $doc) {
        $out[] = map_body_image_document((array) $doc);
    }
    json_response($out);
}

// POST /api/send-email (contact form – proxy success for frontend)
if ($method === 'POST' && ($segments[0] ?? '') === 'send-email') {
    json_response(['success' => true, 'message' => 'Form received']);
}

json_response(['error' => 'Not found', 'route' => $route], 404);
