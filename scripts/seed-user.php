<?php
/**
 * Optional: create default admin user (email + password only)
 * Run once: php scripts/seed-user.php your@email.com yourpassword
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$email = $argv[1] ?? 'admin@sisgain.ae';
$password = $argv[2] ?? 'admin123';

$users = db()->selectCollection(COL_USERS);
$existing = $users->findOne(['email' => strtolower($email)]);
if ($existing) {
    echo "User already exists: {$email}\n";
    exit(0);
}

$id = next_id(COL_USERS);
$localPart = strtolower(trim((string) strstr((string) $email, '@', true) ?: $email));
$fullname = trim(ucwords(str_replace(['-', '_', '.'], ' ', $localPart)));
if ($fullname === '') {
    $fullname = 'Admin';
}

$users->insertOne([
    'id' => $id,
    'fullname' => $fullname,
    'email' => strtolower($email),
    'password' => password_hash($password, PASSWORD_DEFAULT),
]);

echo "Default user created.\n";
echo "Email: {$email}\n";
echo "Password: (as provided)\n";
