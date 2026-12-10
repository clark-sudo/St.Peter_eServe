<?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING);
ini_set('display_errors', '0');

if (session_status() === PHP_SESSION_NONE) {
    ob_start();
}

if (!defined('MAX_BENEFICIARIES')) {
    define('MAX_BENEFICIARIES', 3); // allowed number of beneficiaries
}

if (!defined('MAX_ID_FILE_SIZE')) {
    define('MAX_ID_FILE_SIZE', 5 * 1024 * 1024);
}

if (!defined('ALLOWED_ID_TYPES'))  {
    define('ALLOWED_ID_TYPES', ['image/jpeg','image/png','image/webp']);
}

if (!defined('UPLOAD_DIR'))        {
    define('UPLOAD_DIR', _DIR_ . '/uploads/ids/');
}

$dbUrl = getenv("DATABASE_URL") ?: ($_ENV["DATABASE_URL"] ?? ($_SERVER["DATABASE_URL"] ?? null));

if ($dbUrl) {
    $p = parse_url($dbUrl);                 // mysql-624c61a-clarksonlimuco29-933d.h.aivencloud.com:28372/defaultdb
    define('DB_HOST', $p['host']);
    define('DB_PORT', $p['port'] ?? 3306);
    define('DB_NAME', ltrim(rawurldecode($p['path'] ?? '/defaultdb'), '/'));
    define('DB_USER', rawurldecode($p['user'] ?? 'avnadmin'));
    define('DB_PASS', rawurldecode($p['pass'] ?? ''));
} else {
    // Local XAMPP fallback (use 127.0.0.1, not localhost, to force TCP instead of a socket)
    define('DB_HOST', '127.0.0.1');
    define('DB_PORT', 3306);
    define('DB_NAME', 'db_stpeter');
    define('DB_USER', 'root');
    define('DB_PASS', '');
}
