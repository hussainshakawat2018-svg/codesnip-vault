<?php
// Auto-detect base path: '/codesnip-vault' on local XAMPP, '' on Render root deployment
if (!defined('BASE_PATH')) {
    $envBasePath = getenv('APP_BASE_PATH');
    if ($envBasePath !== false) {
        $basePath = rtrim($envBasePath, '/');
    } else {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        if (strpos($scriptName, '/codesnip-vault/') === 0 || strpos($requestUri, '/codesnip-vault') === 0) {
            $basePath = '/codesnip-vault';
        } else {
            $basePath = '';
        }
    }
    define('BASE_PATH', $basePath);
}
