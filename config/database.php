<?php
/**
 * config/database.php
 * PDO Database Connection for WellCare
 *
 * Usage in other files:
 *   require_once __DIR__ . '/../config/database.php';
 *   $pdo->prepare(...);
 */

// ---- Configuration ----
// LOCAL (Laragon) settings. Later we can move these to .env
$db_host = '127.0.0.1';
$db_name = 'wellcare_db';
$db_user = 'root';
$db_pass = 'Nisha@321';           // Laragon default: empty password
$db_charset = 'utf8mb4';

// ---- DSN ----
$dsn = "mysql:host=$db_host;dbname=$db_name;charset=$db_charset";

// ---- PDO Options (security + usability) ----
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // real prepared statements
];

// ---- Connect ----
try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // NEVER show real error to public in production
    // For learning/dev we show a clean message
    http_response_code(500);
    die('Database connection failed. Please check config/database.php and ensure MySQL is running.');
}

/**
 * Helper: Get single row
 */
function db_fetch_one(PDO $pdo, string $sql, array $params = []) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch();
}

/**
 * Helper: Get all rows
 */
function db_fetch_all(PDO $pdo, string $sql, array $params = []) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Helper: Execute write query (INSERT/UPDATE/DELETE), return affected rows
 */
function db_execute(PDO $pdo, string $sql, array $params = []) {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}