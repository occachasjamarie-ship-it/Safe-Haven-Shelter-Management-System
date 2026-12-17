<?php
require_once __DIR__ . '/config.php';

if (Auth::loggedIn()) {
    redirect('index.php');
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verify();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif (!hash_equals($password, $confirmPassword)) {
        $error = 'Passwords do not match.';
    } elseif (Auth::usernameExists($store, $username)) {
        $error = 'That username is already in use.';
    } elseif (Auth::register($store, $username, $password)) {
        redirect('login.php?registered=1');
    } else {
        $error = 'Account could not be created.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account | Safe Haven</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="brand-mark">SH</div>
        <p class="eyebrow">SHELTER ADMINISTRATION DEMO</p>
        <h1>Create an account</h1>
        <p class="muted">Register to access Safe Haven.</p>
        <?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <label>Username</label>
            <input name="username" required minlength="3" autocomplete="username" value="<?= e($username) ?>">
            <label>Password</label>
            <input type="password" name="password" required minlength="8" autocomplete="new-password">
            <label>Confirm password</label>
            <input type="password" name="confirm_password" required minlength="8" autocomplete="new-password">
            <button class="btn primary full" type="submit">Create account</button>
        </form>
        <p class="tiny muted auth-switch">Already have an account? <a href="login.php"><strong>Sign in</strong></a></p>
    </div>
</body>
</html>
