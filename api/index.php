<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Default to home.php when visiting the root "/"
if ($uri === '/' || $uri === '') {
    require _DIR_ . '/../home.php';
    exit;
}

// Resolve requested PHP file inside stpeter-frontend
$file = realpath(_DIR_ . '/..' . $uri);
$baseDir = realpath(_DIR_ . '/..');

// Security check: ensure the file is inside stpeter-frontend and is a .php file
if ($file && strpos($file, $baseDir) === 0 && is_file($file) && pathinfo($file, PATHINFO_EXTENSION) === 'php') {
    require $file;
    exit;
}

http_response_code(404);
echo "404 Not Found";
