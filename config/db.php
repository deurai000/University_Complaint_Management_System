<?php

declare(strict_types=1);

require_once __DIR__ . '/settings.php';

$host = getenv('UCMS_DB_HOST') ?: 'localhost';
$dbname = getenv('UCMS_DB_NAME') ?: 'ucms_db';
$username = getenv('UCMS_DB_USER') ?: 'root';
$password = getenv('UCMS_DB_PASSWORD') ?: '';

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE =>
                PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {

    http_response_code(500);

    exit(
        'Database connection failed. Check your XAMPP settings.'
    );

}
