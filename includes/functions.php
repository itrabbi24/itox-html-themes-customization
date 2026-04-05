<?php

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'Please login first.');
        redirect('login.php');
    }
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function format_money(float $amount): string
{
    return '$' . number_format($amount, 2);
}

function page_is(string $filename): bool
{
    return basename($_SERVER['PHP_SELF']) === $filename;
}

function page_in(array $filenames): bool
{
    return in_array(basename($_SERVER['PHP_SELF']), $filenames, true);
}

function app_logo_url(): string
{
    if (defined('APP_LOGO') && APP_LOGO !== '') {
        return APP_LOGO;
    }

    return 'assets/branding/itox-logo-dark.svg';
}

function app_logo_white_url(): string
{
    if (defined('APP_LOGO') && APP_LOGO !== '') {
        return APP_LOGO;
    }

    return 'assets/branding/itox-logo-light.svg';
}

function app_logo_toggle_url(): string
{
    if (defined('APP_LOGO') && APP_LOGO !== '') {
        return APP_LOGO;
    }

    return 'assets/branding/itox-logo-dark.svg';
}
