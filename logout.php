<?php
/*
 * logout.php
 * Ends the session (POST only, with CSRF check) and returns to Login.
 */

declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_is_valid()) {
    go_to(current_user() ? 'dashboard.php' : 'login.php');
}

$_SESSION = [];
session_regenerate_id(true);
flash('success', 'You have been logged out.');
go_to('login.php');
