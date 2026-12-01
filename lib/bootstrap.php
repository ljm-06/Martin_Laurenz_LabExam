<?php
/*
 * lib/bootstrap.php
 * Loaded at the top of every page: starts the session and pulls in
 * the database connection, helpers, and validation rules.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_name('KEYSPACESESSID');
    session_start();
}

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/validation.php';
