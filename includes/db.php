<?php
function loadEnv($path) {
    if (!file_exists($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        putenv("$name=$value");
        $_ENV[$name] = $value;
    }
}

loadEnv(__DIR__ . '/../.env');

$host = getenv('DB_HOST') ?: 'sql308.infinityfree.com';
$user = getenv('DB_USER') ?: 'if0_41658902';
$password = getenv('DB_PASSWORD') ?: 'dusber123';
$database = getenv('DB_NAME') ?: 'if0_41658902_inventory_tracker';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>