<?php
/*
 * lib/database.php
 * Opens one MySQLi connection per request (prepared statements only).
 */

declare(strict_types=1);

function connect_db(): mysqli
{
    static $connection = null;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    $settingsFile = __DIR__ . '/../config/database.php';
    if (!is_file($settingsFile)) {
        $settingsFile = __DIR__ . '/../config/database.sample.php';
    }
    $settings = require $settingsFile;

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $connection = new mysqli(
            $settings['host'],
            $settings['username'],
            $settings['password'],
            $settings['database'],
            (int) $settings['port']
        );
        $connection->set_charset('utf8mb4');
    } catch (mysqli_sql_exception $error) {
        error_log('[KeySpace] Database connection failed: ' . $error->getMessage());
        http_response_code(503);
        exit('KeySpace is unavailable right now. Please check that MySQL is running.');
    }

    return $connection;
}

/** Returns the user row for an email address, or null if none exists. */
function find_user_by_email(string $email): ?array
{
    $query = connect_db()->prepare(
        'SELECT user_id, full_name, email, password_hash FROM accounts WHERE email = ? LIMIT 1'
    );
    $query->bind_param('s', $email);
    $query->execute();
    $row = $query->get_result()->fetch_assoc();
    $query->close();

    return $row ?: null;
}

/** Saves a new account. The password is hashed before it is stored. */
function create_user(string $fullName, string $email, string $password): void
{
    $hash  = password_hash($password, PASSWORD_DEFAULT);
    $query = connect_db()->prepare(
        'INSERT INTO accounts (full_name, email, password_hash) VALUES (?, ?, ?)'
    );
    $query->bind_param('sss', $fullName, $email, $hash);
    $query->execute();
    $query->close();
}

/** Records the time of the latest successful login. */
function touch_last_login(int $userId): void
{
    $query = connect_db()->prepare('UPDATE accounts SET last_login_at = NOW() WHERE user_id = ?');
    $query->bind_param('i', $userId);
    $query->execute();
    $query->close();
}
