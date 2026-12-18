<?php
require_once __DIR__ . '/config.php';

try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . (int) DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $hasDbUrl =
        !empty($_ENV['DATABASE_URL']) ||
        !empty($_SERVER['DATABASE_URL']) ||
        (bool) getenv('DATABASE_URL');

    $caPath = __DIR__ . '/ca.pem';

    if ($hasDbUrl && is_file($caPath)) {
        $options[PDO::MYSQL_ATTR_SSL_CA]                 = $caPath;
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    die(json_encode([
        'status'  => 'error',
        'message' => 'Database connection failed: ' . $e->getMessage()
    ]));
}
