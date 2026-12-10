<?php
/**
 * Zer0S database installer.
 *
 * Creates only the tables used by the current game. The database itself must
 * already exist and the configured MySQL user must have CREATE/ALTER rights.
 * Safe to run more than once: existing data is not deleted or overwritten.
 */

require_once __DIR__ . '/config.php';

header('Content-Type: text/html; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    exit('Method not allowed.');
}

try {
    $pdo = get_pdo_connection();

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            username VARCHAR(255) NOT NULL,
            life INT NOT NULL DEFAULT 1,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS options (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            s3r SMALLINT UNSIGNED NOT NULL DEFAULT 255,
            s3g SMALLINT UNSIGNED NOT NULL DEFAULT 255,
            s3b SMALLINT UNSIGNED NOT NULL DEFAULT 255,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Migrate the older Zer0S users table, which did not contain the life field.
    $userColumns = $pdo->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('life', $userColumns, true)) {
        $pdo->exec('ALTER TABLE users ADD COLUMN life INT NOT NULL DEFAULT 1 AFTER username');
    }

    if (!in_array('created_at', $userColumns, true)) {
        $pdo->exec(
            'ALTER TABLE users ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP'
        );
    }

    // Do not silently continue if an existing table has an incompatible schema.
    $requiredColumns = [
        'users' => ['id', 'username', 'life', 'created_at'],
        'options' => ['id', 's3r', 's3g', 's3b'],
    ];

    foreach ($requiredColumns as $table => $required) {
        $columns = $pdo->query("SHOW COLUMNS FROM `{$table}`")->fetchAll(PDO::FETCH_COLUMN);
        $missing = array_values(array_diff($required, $columns));

        if ($missing) {
            throw new RuntimeException(
                "La table {$table} existe mais certaines colonnes requises manquent : " .
                implode(', ', $missing)
            );
        }
    }

    $optionCount = (int) $pdo->query('SELECT COUNT(*) FROM options')->fetchColumn();

    if ($optionCount === 0) {
        $statement = $pdo->prepare(
            'INSERT INTO options (s3r, s3g, s3b) VALUES (:red, :green, :blue)'
        );
        $statement->execute([
            ':red' => 255,
            ':green' => 255,
            ':blue' => 255,
        ]);
    }

    echo '<!doctype html><html lang="fr"><meta charset="utf-8"><title>Zer0S - Installation</title>';
    echo '<body><h1>Installation Zer0S terminée</h1>';
    echo '<p>Les tables <code>users</code> et <code>options</code> sont prêtes.</p>';
    echo '<p>Aucune donnée existante n’a été supprimée.</p>';
    echo '<p><a href="ep/02_restore_db/index.php">Continuer vers Zer0S</a></p>';
    echo '</body></html>';

} catch (Throwable $exception) {
    error_log('[Zer0S installer] ' . $exception->getMessage());
    http_response_code(500);

    echo '<!doctype html><html lang="fr"><meta charset="utf-8"><title>Zer0S - Installation</title>';
    echo '<body><h1>Installation impossible</h1>';
    echo '<p>Vérifie les paramètres MySQL dans <code>game/config.local.php</code>, ';
    echo 'l’existence de la base configurée et les droits de création de tables.</p>';
    echo '</body></html>';
}
