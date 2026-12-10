<?php
require_once __DIR__ . '/app.php';

if (file_exists(__DIR__ . '/local.php')) {
    require_once __DIR__ . '/local.php';
}

if (!defined('GOOGLE_CLIENT_ID')) {
    define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '');
}
if (!defined('GOOGLE_CLIENT_SECRET')) {
    define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET') ?: '');
}
if (!defined('GOOGLE_REDIRECT_URI')) {
    $envRedirect = getenv('GOOGLE_REDIRECT_URI');
    $envAppUrl   = getenv('APP_URL');
    if ($envRedirect !== false && $envRedirect !== '') {
        define('GOOGLE_REDIRECT_URI', $envRedirect);
    } elseif ($envAppUrl !== false && $envAppUrl !== '') {
        define('GOOGLE_REDIRECT_URI', rtrim($envAppUrl, '/') . '/public/google_callback.php');
    } else {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $scheme = $isHttps ? 'https' : 'http';
        $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
        define('GOOGLE_REDIRECT_URI', $scheme . '://' . $host . BASE_PATH . '/public/google_callback.php');
    }
}
