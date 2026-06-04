<?php
/**
 * Admin authentication helpers
 */

declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/database.php';

function admin_login(string $email, string $password): bool
{
    $email = strtolower(trim($email));
    $user = db()->selectCollection(COL_USERS)->findOne(['email' => $email]);

    if (!$user || empty($user['password'])) {
        return false;
    }

    $storedPassword = (string) $user['password'];
    $isValid = password_verify($password, $storedPassword);

    // Backward compatibility: allow legacy plain-text passwords from old dumps.
    if (!$isValid && $storedPassword !== '') {
        $isLegacyPlain = (password_get_info($storedPassword)['algo'] ?? null) === null
            || (password_get_info($storedPassword)['algo'] ?? 0) === 0;
        if ($isLegacyPlain && hash_equals($storedPassword, $password)) {
            $isValid = true;
            // Upgrade to bcrypt hash after successful legacy login.
            try {
                db()->selectCollection(COL_USERS)->updateOne(
                    ['id' => (int) ($user['id'] ?? 0)],
                    ['$set' => ['password' => password_hash($password, PASSWORD_DEFAULT)]]
                );
            } catch (Throwable) {
                // Do not block login if background upgrade fails.
            }
        }
    }

    if (!$isValid) {
        return false;
    }

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name(SESSION_NAME);
        session_start();
    }

    session_regenerate_id(true);
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = $email;
    $_SESSION['admin_id'] = (string) $user['_id'];

    return true;
}

function admin_logout(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name(SESSION_NAME);
        session_start();
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
