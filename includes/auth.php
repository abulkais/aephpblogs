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

    if (!password_verify($password, (string) $user['password'])) {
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
