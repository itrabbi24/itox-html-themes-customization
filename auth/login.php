<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        set_flash('danger', 'Email and password are required.');
        redirect('login.php');
    }

    $statement = db()->prepare('SELECT id, full_name, email, password, role FROM users WHERE email = :email LIMIT 1');
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        set_flash('danger', 'Invalid login credentials.');
        redirect('login.php');
    }

    unset($user['password']);
    $_SESSION['user'] = $user;

    set_flash('success', 'Login successful. Welcome back!');
    redirect('dashboard.php');
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?= e(APP_NAME) ?></title>
    <link rel="icon" href="<?= e(ASSET_PATH) ?>/images/brand-logos/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/libs/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/css/styles.css">
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/css/icons.css">
    <link rel="stylesheet" href="assets/custom.css">
</head>
<body class="login-page">
    <div class="login-wrapper">
        <section class="login-hero">
            <img src="<?= e(app_logo_white_url()) ?>" alt="Logo" class="img-fluid mb-4" style="max-width: 180px;">
            <span class="badge bg-white text-primary mb-3">Raw PHP Theme Customization</span>
            <h1>Simple, readable and ready for CRUD.</h1>
            <p>This version uses plain PHP, sessions, PDO and your existing theme assets so it stays easy to edit later.</p>

            <div class="login-points">
                <div>
                    <strong>Modules included</strong>
                    Login, dashboard, logout and three complete CRUD menus.
                </div>
                <div>
                    <strong>Developer credit</strong>
                    Customized by ARG RABBI from GitHub profile `itrabbi24`.
                </div>
                <div>
                    <strong>Demo access</strong>
                    Email: `admin@example.com` and Password: `Admin@123`
                </div>
            </div>
        </section>

        <section class="card custom-card login-card border-0">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-4">
                    <h2 class="mb-2">Login</h2>
                    <p class="text-muted mb-0">Use the demo admin account from the SQL script.</p>
                </div>

                <?php if ($flash): ?>
                    <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
                        <?= e($flash['message']) ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="ri-login-circle-line me-1"></i>
                        Login Now
                    </button>
                </form>

                <div class="text-center mt-4 text-muted">
                    <p class="mb-1">Theme base: ITox customized admin</p>
                    <p class="mb-0">
                        Customized by
                        <a href="https://github.com/itrabbi24" target="_blank" rel="noopener noreferrer">ARG RABBI</a>
                    </p>
                </div>
            </div>
        </section>
    </div>

    <script src="<?= e(ASSET_PATH) ?>/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>


