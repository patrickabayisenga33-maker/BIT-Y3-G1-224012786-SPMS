<?php
declare(strict_types=1);

/** PDO connection. Local XAMPP defaults can be overridden with environment variables. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('SPMS_DB_HOST') ?: '127.0.0.1';
    $name = getenv('SPMS_DB_NAME') ?: 'spms_database';
    $user = getenv('SPMS_DB_USER');
    $pass = getenv('SPMS_DB_PASS');

    if (!is_string($user) || $user === '' || !is_string($pass) || $pass === '') {
        throw new RuntimeException(
            'Database credentials are not configured. Set SPMS_DB_USER and SPMS_DB_PASS.'
        );
    }

    $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $exception) {
        error_log('SPMS database connection error: ' . $exception->getMessage());
        throw new RuntimeException('The database is not available. Check the SPMS database configuration.');
    }

    return $pdo;
}
