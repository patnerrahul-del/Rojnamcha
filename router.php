<?php
/**
 * SHIV SHAKTI HP GAS - LOCALHOST SERVER ROUTER
 * High-performance router for PHP built-in web server (php -S)
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$filePath = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $uri);

// 1. If static file exists, serve it directly
if ($uri !== '/' && file_exists($filePath) && !is_dir($filePath)) {
    return false;
}

// 2. Route API calls
if ($uri === '/api' || str_starts_with($uri, '/api/') || $uri === '/api.php') {
    require_once __DIR__ . DIRECTORY_SEPARATOR . 'api.php';
    return true;
}

// 3. Fallback to index.html for Single Page Application (SPA) routing
if (file_exists(__DIR__ . DIRECTORY_SEPARATOR . 'index.html')) {
    require_once __DIR__ . DIRECTORY_SEPARATOR . 'index.html';
    return true;
}

return false;
