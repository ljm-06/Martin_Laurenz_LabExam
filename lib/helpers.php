<?php
/*
 * lib/helpers.php
 * Small helpers for output escaping, redirects, flash notices,
 * CSRF protection, and the signed-in user.
 */

declare(strict_types=1);

/** Escapes text before it is printed into HTML. */
function h(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Redirects to another page and stops the script. */
function go_to(string $page): never
{
    header('Location: ' . $page);
    exit;
}

/** Reads a submitted text field safely (missing or array values become ''). */
function input(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? $value : '';
}

/* ---------- Flash notices (shown once, on the next page) ---------- */

function flash(string $kind, string $message): void
{
    $_SESSION['notice'] = ['kind' => $kind, 'message' => $message];
}

function take_flash(): ?array
{
    $notice = $_SESSION['notice'] ?? null;
    unset($_SESSION['notice']);
    return $notice;
}

/* ---------- CSRF token ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}

function csrf_is_valid(): bool
{
    return hash_equals(csrf_token(), input('csrf'));
}

/* ---------- Signed-in user ---------- */

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function sign_in(array $account): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'    => (int) $account['user_id'],
        'name'  => $account['full_name'],
        'email' => $account['email'],
    ];
}

function guest_only(): void
{
    if (current_user() !== null) {
        go_to('dashboard.php');
    }
}

/* ---------- Form markup ---------- */

/** Extra attributes for an input that failed validation. */
function invalid_attrs(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '';
    }
    return ' class="is-invalid" aria-invalid="true" aria-describedby="' . h($field) . '-msg"';
}

/** The red message printed under an input that failed validation. */
function error_text(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '<p class="field-msg" id="' . h($field) . '-msg" hidden></p>';
    }
    return '<p class="field-msg" id="' . h($field) . '-msg">' . h($errors[$field]) . '</p>';
}

/** A notice banner (kind: success or error). */
function notice(string $kind, string $message): string
{
    $kind = $kind === 'success' ? 'success' : 'error';
    $icon = $kind === 'success'
        ? '<path d="M5 12.5l4.2 4.2L19 7"/>'
        : '<path d="M12 7v6"/><path d="M12 16.8v.2"/>';

    return '<div class="notice notice--' . $kind . '" role="' . ($kind === 'error' ? 'alert' : 'status') . '">'
        . '<span class="notice__icon"><svg viewBox="0 0 24 24" aria-hidden="true">' . $icon . '</svg></span>'
        . '<span>' . h($message) . '</span></div>';
}
