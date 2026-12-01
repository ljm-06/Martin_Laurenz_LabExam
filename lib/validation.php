<?php
/*
 * lib/validation.php
 * Server-side validation rules. Each function returns an error message,
 * or null when the value is valid. The same rules are mirrored in
 * assets/js/keyspace.js for instant feedback, but the server is the
 * one that decides.
 */

declare(strict_types=1);

const PASSWORD_MIN = 8;
const PASSWORD_MAX = 72;

function check_full_name(string $name): ?string
{
    if ($name === '') {
        return 'Please enter your full name.';
    }
    $length = mb_strlen($name);
    if ($length < 2 || $length > 60) {
        return 'Full name must be between 2 and 60 characters.';
    }
    if (!preg_match("/^[\p{L}][\p{L} .'\-]*$/u", $name)) {
        return 'Use letters, spaces, periods, apostrophes, or hyphens only.';
    }
    return null;
}

function check_email(string $email): ?string
{
    if ($email === '') {
        return 'Please enter your email.';
    }
    if (strlen($email) > 120) {
        return 'Email must be 120 characters or fewer.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Enter a valid email, like name@example.com.';
    }
    return null;
}

/** Full strength rules, used on the registration page. */
function check_new_password(string $password): ?string
{
    if ($password === '') {
        return 'Please create a password.';
    }
    if (strlen($password) < PASSWORD_MIN) {
        return 'Password must be at least 8 characters.';
    }
    if (strlen($password) > PASSWORD_MAX) {
        return 'Password must be 72 characters or fewer.';
    }

    $missing = [];
    if (!preg_match('/[A-Z]/', $password)) {
        $missing[] = 'an uppercase letter';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $missing[] = 'a lowercase letter';
    }
    if (!preg_match('/[0-9]/', $password)) {
        $missing[] = 'a number';
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $missing[] = 'a symbol';
    }
    if ($missing !== []) {
        return 'Password still needs ' . join_list($missing) . '.';
    }
    return null;
}

function check_confirmation(string $password, string $confirm): ?string
{
    if ($confirm === '') {
        return 'Please re-enter your password.';
    }
    if (!hash_equals($password, $confirm)) {
        return 'Passwords do not match.';
    }
    return null;
}

/** "a, b and c" */
function join_list(array $items): string
{
    if (count($items) === 1) {
        return $items[0];
    }
    $last = array_pop($items);
    return implode(', ', $items) . ' and ' . $last;
}
