<?php

require_once __DIR__ . '/../config/app.php';

if (APP_INSTALLED) {
    redirect('login.php');
}

function installer_write_config(array $config): void
{
    $content = "<?php\n\nreturn " . var_export($config, true) . ";\n";
    if (file_put_contents(APP_CONFIG_FILE, $content) === false) {
        throw new RuntimeException('Unable to write generated config file.');
    }
}

function installer_check_environment(): array
{
    return [
        'php' => version_compare(PHP_VERSION, '8.0.0', '>='),
        'pdo' => extension_loaded('pdo'),
        'pdo_mysql' => extension_loaded('pdo_mysql'),
        'fileinfo' => extension_loaded('fileinfo'),
        'uploads' => is_writable(APP_ROOT . '/assets/uploads') || (!file_exists(APP_ROOT . '/assets/uploads') && is_writable(APP_ROOT . '/assets')),
        'config' => is_writable(dirname(APP_CONFIG_FILE)),
    ];
}

function installer_execute_schema(array $setup): void
{
    $dsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $setup['db_host'], $setup['db_port']);
    $pdo = new PDO($dsn, $setup['db_user'], $setup['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $databaseName = str_replace('`', '``', $setup['db_name']);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$databaseName}`");

    $schema = file_get_contents(APP_ROOT . '/database/schema.sql');
    if ($schema === false) {
        throw new RuntimeException('Unable to read database/schema.sql.');
    }

    $schema = str_replace('`rixzo_raw_php`', '`' . $databaseName . '`', $schema);
    $schema = preg_replace('/INSERT INTO `users`[\s\S]*?ON DUPLICATE KEY UPDATE `full_name` = VALUES\(`full_name`\), `password` = VALUES\(`password`\), `role` = VALUES\(`role`\);/m', '', $schema);

    $statements = preg_split('/;\s*\n/', trim($schema));
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if ($statement === '') {
            continue;
        }
        $pdo->exec($statement);
    }

    $statement = $pdo->prepare('INSERT INTO users (full_name, email, password, role) VALUES (:full_name, :email, :password, :role) ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), password = VALUES(password), role = VALUES(role)');
    $statement->execute([
        'full_name' => $setup['admin_name'],
        'email' => $setup['admin_email'],
        'password' => password_hash($setup['admin_password'], PASSWORD_DEFAULT),
        'role' => 'admin',
    ]);
}

$environment = installer_check_environment();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $required = [
        'project_name' => trim($_POST['project_name'] ?? ''),
        'db_host' => trim($_POST['db_host'] ?? ''),
        'db_port' => trim($_POST['db_port'] ?? ''),
        'db_name' => trim($_POST['db_name'] ?? ''),
        'db_user' => trim($_POST['db_user'] ?? ''),
        'admin_name' => trim($_POST['admin_name'] ?? ''),
        'admin_email' => trim($_POST['admin_email'] ?? ''),
        'admin_password' => $_POST['admin_password'] ?? '',
    ];

    foreach ($environment as $check => $passed) {
        if (!$passed) {
            $error = 'Environment check failed for: ' . $check;
            break;
        }
    }

    foreach ($required as $field => $value) {
        if ($error === null && $value === '') {
            $error = 'Please fill in all required fields. Missing: ' . $field;
        }
    }

    if ($error === null && !filter_var($required['admin_email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid admin email address.';
    }

    if ($error === null && strlen($required['admin_password']) < 6) {
        $error = 'Admin password must be at least 6 characters long.';
    }

    if ($error === null) {
        try {
            $logoPath = '';
            if (!empty($_FILES['logo_file']['name'] ?? '')) {
                $extension = strtolower(pathinfo($_FILES['logo_file']['name'], PATHINFO_EXTENSION));
                $allowed = ['png', 'jpg', 'jpeg', 'svg', 'webp'];
                if (!in_array($extension, $allowed, true)) {
                    throw new RuntimeException('Logo file must be png, jpg, jpeg, svg or webp.');
                }

                $targetName = 'project-logo.' . $extension;
                $targetPath = APP_ROOT . '/assets/uploads/' . $targetName;
                if (!move_uploaded_file($_FILES['logo_file']['tmp_name'], $targetPath)) {
                    throw new RuntimeException('Failed to upload logo file.');
                }
                $logoPath = 'assets/uploads/' . $targetName;
            }

            $setup = [
                'db_host' => $required['db_host'],
                'db_port' => $required['db_port'],
                'db_name' => $required['db_name'],
                'db_user' => $required['db_user'],
                'db_pass' => $_POST['db_pass'] ?? '',
                'admin_name' => $required['admin_name'],
                'admin_email' => $required['admin_email'],
                'admin_password' => $required['admin_password'],
            ];

            installer_execute_schema($setup);

            installer_write_config([
                'installed' => true,
                'project_name' => $required['project_name'],
                'project_tagline' => trim($_POST['project_tagline'] ?? '') ?: 'Raw PHP admin dashboard customized as ITox.',
                'logo_path' => $logoPath,
                'db_host' => $required['db_host'],
                'db_port' => $required['db_port'],
                'db_name' => $required['db_name'],
                'db_user' => $required['db_user'],
                'db_pass' => $_POST['db_pass'] ?? '',
                'admin_name' => $required['admin_name'],
                'admin_email' => $required['admin_email'],
            ]);

            set_flash('success', 'Setup completed successfully. Please log in with your new admin account.');
            redirect('login.php');
        } catch (Throwable $exception) {
            $error = $exception->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Wizard | <?= e(APP_NAME) ?></title>
    <link rel="icon" href="<?= e(ASSET_PATH) ?>/images/brand-logos/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/libs/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/css/styles.css">
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/css/icons.css">
    <link rel="stylesheet" href="assets/custom.css">
</head>
<body class="login-page">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card custom-card login-card border-0 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-lg-5">
                            <div class="login-hero h-100 rounded-0 d-flex flex-column justify-content-center">
                                <span class="badge bg-white text-primary mb-3 w-fit-content">Setup Wizard</span>
                                <h1>Finish the project setup in one step.</h1>
                                <p>Enter project information, database credentials and admin account details. The wizard will validate the environment, create the database and import the schema automatically.</p>
                                <div class="login-points">
                                    <div><strong>Environment Check</strong>PHP, PDO MySQL, uploads and config permissions are verified before install.</div>
                                    <div><strong>Database Setup</strong>The selected database is created and your schema is imported automatically.</div>
                                    <div><strong>Error Handling</strong>Missing fields and runtime issues are surfaced directly in the wizard.</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="card-body p-4 p-lg-5">
                                <div class="mb-4">
                                    <h2 class="mb-2">Installer</h2>
                                    <p class="text-muted mb-0">Run this once. After setup, the app will redirect to login automatically.</p>
                                </div>

                                <?php if ($error): ?>
                                    <div class="alert alert-danger"><?= e($error) ?></div>
                                <?php endif; ?>

                                <div class="alert alert-light border mb-4">
                                    <div class="row g-2">
                                        <?php foreach ($environment as $label => $passed): ?>
                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center justify-content-between small">
                                                    <span><?= e(strtoupper(str_replace('_', ' ', $label))) ?></span>
                                                    <span class="badge <?= $passed ? 'bg-success' : 'bg-danger' ?>"><?= $passed ? 'OK' : 'Missing' ?></span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <form method="post" enctype="multipart/form-data">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Project Name *</label>
                                            <input type="text" class="form-control" name="project_name" value="<?= e($_POST['project_name'] ?? 'ITox') ?>" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Project Tagline</label>
                                            <input type="text" class="form-control" name="project_tagline" value="<?= e($_POST['project_tagline'] ?? APP_TAGLINE) ?>">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Custom Logo</label>
                                            <input type="file" class="form-control" name="logo_file" accept=".png,.jpg,.jpeg,.svg,.webp">
                                        </div>

                                        <div class="col-12"><h5 class="mb-0 mt-2">Database</h5></div>
                                        <div class="col-md-6"><label class="form-label">DB Host *</label><input type="text" class="form-control" name="db_host" value="<?= e($_POST['db_host'] ?? '127.0.0.1') ?>" required></div>
                                        <div class="col-md-6"><label class="form-label">DB Port *</label><input type="text" class="form-control" name="db_port" value="<?= e($_POST['db_port'] ?? '3306') ?>" required></div>
                                        <div class="col-md-6"><label class="form-label">DB Name *</label><input type="text" class="form-control" name="db_name" value="<?= e($_POST['db_name'] ?? 'rixzo_raw_php') ?>" required></div>
                                        <div class="col-md-6"><label class="form-label">DB User *</label><input type="text" class="form-control" name="db_user" value="<?= e($_POST['db_user'] ?? 'root') ?>" required></div>
                                        <div class="col-12"><label class="form-label">DB Password</label><input type="password" class="form-control" name="db_pass"></div>

                                        <div class="col-12"><h5 class="mb-0 mt-2">Admin Account</h5></div>
                                        <div class="col-md-6"><label class="form-label">Admin Name *</label><input type="text" class="form-control" name="admin_name" value="<?= e($_POST['admin_name'] ?? 'ARG RABBI') ?>" required></div>
                                        <div class="col-md-6"><label class="form-label">Admin Email *</label><input type="email" class="form-control" name="admin_email" value="<?= e($_POST['admin_email'] ?? 'admin@example.com') ?>" required></div>
                                        <div class="col-12"><label class="form-label">Admin Password *</label><input type="password" class="form-control" name="admin_password" required></div>
                                    </div>

                                    <button type="submit" class="btn btn-primary mt-4"><i class="ri-settings-3-line me-1"></i>Complete Setup</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

