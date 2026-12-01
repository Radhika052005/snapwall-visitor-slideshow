<?php
declare(strict_types=1);

/**
 * Database connection factory using PDO.
 * Reads optional environment variables with local XAMPP defaults.
 */
function create_pdo_connection(): PDO
{
    $host = getenv('DB_HOST') ?: 'localhost';
    $db   = getenv('DB_NAME') ?: 'snapwall_slideshow';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $charset = 'utf8mb4';

    $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    return new PDO($dsn, $user, $pass, $options);
}

if (!defined('SKIP_DB_BOOTSTRAP')) {
    try {
        $pdo = create_pdo_connection();
    } catch (PDOException $e) {
        http_response_code(500);
        exit('Database connection failed. Check config/database.php and import database/visitor_slideshow.sql.');
    }
}
