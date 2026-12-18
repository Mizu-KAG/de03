<?php
$cfg = [];
$configFile = __DIR__ . '/db_config.php';
if (file_exists($configFile)) {
    $loaded = require $configFile;
    if (is_array($loaded)) {
        $cfg = $loaded;
    }
}

$host = getenv('DB_HOST') ?: ($cfg['host'] ?? '127.0.0.1');
$port = getenv('DB_PORT') ?: ($cfg['port'] ?? '3306');
$name = getenv('DB_NAME') ?: ($cfg['name'] ?? 'de03_db');
$user = getenv('DB_USER') ?: ($cfg['user'] ?? 'root');
$pass = getenv('DB_PASS');
if ($pass === false) {
    $pass = $cfg['pass'] ?? '';
}

$pdo = null;
$dbError = null;

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    $dbError = $e->getMessage();
}