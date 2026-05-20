<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if (is_admin_logged_in()) {
    header('Location: ' . BASE_PATH . '/admin/dashboard');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf($_POST['_csrf'] ?? null)) {
        $error = 'Invalid request.';
    } else {
        $email = sanitize_string($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($email === '' || $password === '') {
            $error = 'User and password are required.';
        } elseif (admin_login($email, $password)) {
            header('Location: ' . BASE_PATH . '/admin/dashboard');
            exit;
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Login | SISGAIN Blog</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?= e(BASE_PATH) ?>/css/PublicBlog.css" />
</head>
<body>
<div class="container">
    <div class="login_container">
        <div class="login_box">
            <h1>Login</h1>
            <p>Please sign in to access the admin panel</p>
            <?php if ($error): ?><p class="error-message"><?= e($error) ?></p><?php endif; ?>
            <form method="post" action="">
                <?= csrf_field() ?>
                <div class="form-group">
                    <input type="text" name="email" placeholder="User" class="form-control" required />
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" class="form-control" required />
                </div>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
