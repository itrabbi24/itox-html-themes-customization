<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('APP_ROOT', dirname(__DIR__));
define('ASSET_PATH', 'dist/assets');
define('APP_CONFIG_FILE', __DIR__ . '/generated.php');

$defaultConfig = [
    'installed' => false,
    'project_name' => 'ITox',
    'project_tagline' => 'Raw PHP admin dashboard customized as ITox.',
    'logo_path' => '',
    'db_host' => '127.0.0.1',
    'db_port' => '3306',
    'db_name' => 'rixzo_raw_php',
    'db_user' => 'root',
    'db_pass' => '',
    'admin_name' => 'ARG RABBI',
    'admin_email' => 'admin@example.com',
];

$generatedConfig = [];
if (file_exists(APP_CONFIG_FILE)) {
    $loadedConfig = require APP_CONFIG_FILE;
    if (is_array($loadedConfig)) {
        $generatedConfig = $loadedConfig;
    }
}

$appConfig = array_merge($defaultConfig, $generatedConfig);

define('APP_INSTALLED', (bool) ($appConfig['installed'] ?? false));
define('APP_NAME', $appConfig['project_name']);
define('APP_TAGLINE', $appConfig['project_tagline']);
define('APP_LOGO', $appConfig['logo_path']);
define('APP_DB_HOST', $appConfig['db_host']);
define('APP_DB_PORT', $appConfig['db_port']);
define('APP_DB_NAME', $appConfig['db_name']);
define('APP_DB_USER', $appConfig['db_user']);
define('APP_DB_PASS', $appConfig['db_pass']);
define('APP_ADMIN_NAME', $appConfig['admin_name']);
define('APP_ADMIN_EMAIL', $appConfig['admin_email']);

require_once APP_ROOT . '/includes/functions.php';

$currentScript = basename($_SERVER['PHP_SELF'] ?? '');
if (!APP_INSTALLED && $currentScript !== 'setup.php') {
    redirect('setup.php');
}

if (APP_INSTALLED && $currentScript === 'setup.php') {
    redirect('login.php');
}

