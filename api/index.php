<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/' || $uri === '') {
    require __DIR__ . '/../home.php';
    exit;
}

$file = realpath(__DIR__ . '/..' . $uri);
$baseDir = realpath(__DIR__ . '/..');

if ($file && strpos($file, $baseDir) === 0 && is_file($file) && pathinfo($file, PATHINFO_EXTENSION) === 'php') {
    require $file;
    exit;
}

http_response_code(404);
echo "404 Not Found";
