<?php
/**
 * Zer0S database configuration.
 *
 * Keep machine-specific credentials in config.local.php (not committed),
 * or provide DB_HOST, DB_NAME, DB_USER and DB_PASSWORD as environment variables.
 */

$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) {
    require_once $localConfig;
}

if (!defined('DB_HOST')) {
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', getenv('DB_NAME') ?: 'slr_26');
}
if (!defined('DB_USER')) {
    define('DB_USER', getenv('DB_USER') ?: 'root');
}
if (!defined('DB_PASSWORD')) {
    $passwordFromEnvironment = getenv('DB_PASSWORD');
    define('DB_PASSWORD', $passwordFromEnvironment !== false ? $passwordFromEnvironment : '');
}

// All game-owned tables use this namespace to avoid collisions with WordPress
// or other applications sharing the same MySQL database.
if (!defined('DB_TABLE_PREFIX')) {
    define('DB_TABLE_PREFIX', 'wod_');
}

/** MySQLi connection retained for legacy episode controllers. */
function get_db_connection(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $connection = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    $connection->set_charset('utf8mb4');

    return $connection;
}

/** PDO connection used by the installer and newer game code. */
function get_pdo_connection(): PDO
{
    static $connection = null;

    if ($connection instanceof PDO) {
        return $connection;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

    $connection = new PDO($dsn, DB_USER, DB_PASSWORD, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $connection;
}
