<?php
require_once __DIR__ . '/config.php';

if (Auth::loggedIn()) {
    redirect('index.php');
}

$error = '';
$success = isset($_GET['registered']) ? 'Account created successfully. You can now sign in.' : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verify();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (Auth::check($store, $username, $password)) {
        redirect('index.php');
    }
    $error = 'Incorrect username or password.';
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Safe Haven</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login-page">
    <div class="login-card">
        <div class="brand-mark">SH</div>
        <p class="eyebrow">SHELTER ADMINISTRATION DEMO</p>
        <h1>Welcome to Safe Haven</h1>
        <p class="muted">Sign in to manage sample shelter records.</p>
        <?php if ($error): ?>
            <div class="alert error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <label>Username</label><input name="username" required autocomplete="username">
            <label>Password</label><input type="password" name="password" required autocomplete="current-password">
            <button class="btn primary full" type="submit">Sign in</button>
        </form>
        <?php if ($success): ?>
            <div class="alert success"><?= e($success) ?></div>
        <?php endif; ?>
        <p class="tiny muted auth-switch">Don't have an account? <a href="register.php"><strong>Create one</strong></a></p>
        <p class="tiny muted">Educational prototype only. Do not enter real resident information.</p>
    </div>
</body>

</html>