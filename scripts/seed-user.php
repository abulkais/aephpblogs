<?php
/**
 * Optional: create default admin user (email + password only)
 * Run once: php scripts/seed-user.php your@email.com yourpassword
 *
 * Or insert directly in MongoDB Atlas:
 * {
 *   "email": "admin@sisgain.ae",
 *   "password": "<bcrypt hash from password_hash()>"
 * }
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$email = $argv[1] ?? 'admin@sisgain.ae';
$password = $argv[2] ?? 'admin123';

if (!extension_loaded('mongodb')) {
    fwrite(STDERR, "Enable ext-mongodb in php.ini first.\n");
    exit(1);
}

$users = db()->selectCollection(COL_USERS);
$existing = $users->findOne(['email' => strtolower($email)]);
if ($existing) {
    echo "User already exists: {$email}\n";
    exit(0);
}

$users->insertOne([
    'email' => strtolower($email),
    'password' => password_hash($password, PASSWORD_DEFAULT),
]);

echo "Default user created.\n";
echo "Email: {$email}\n";
echo "Password: (as provided)\n";
