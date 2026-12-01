<?php
/*
 * register.php
 * "Create an account" page. Validates every field, blocks duplicate
 * emails, hashes the password, and saves the new account.
 */

declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
guest_only();

$fullName = '';
$email    = '';
$errors   = [];
$problem  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = preg_replace('/\s+/u', ' ', trim(input('full_name')));
    $email    = mb_strtolower(trim(input('email')));
    $password = input('password');
    $confirm  = input('confirm_password');

    if (!csrf_is_valid()) {
        $problem = 'Your session expired. Please try again.';
    } else {
        $errors = array_filter([
            'full_name'        => check_full_name($fullName),
            'email'            => check_email($email),
            'password'         => check_new_password($password),
            'confirm_password' => check_confirmation($password, $confirm),
        ]);

        if (!isset($errors['email']) && find_user_by_email($email) !== null) {
            $errors['email'] = 'An account with this email already exists.';
        }

        if ($errors) {
            $problem = 'Please fix the highlighted fields.';
        } else {
            try {
                create_user($fullName, $email, $password);
                flash('success', 'Account created! You can now log in with your new account.');
                go_to('login.php');
            } catch (mysqli_sql_exception $error) {
                if ($error->getCode() === 1062) { // duplicate key (rare race)
                    $errors['email'] = 'An account with this email already exists.';
                    $problem = 'Please fix the highlighted fields.';
                } else {
                    error_log('[KeySpace] Registration failed: ' . $error->getMessage());
                    $problem = 'We could not create your account. Please try again.';
                }
            }
        }
    }
}

$title = 'Create an account';
require __DIR__ . '/partials/top.php';
?>
            <p class="eyebrow">New account</p>
            <h1 class="heading">Create an account</h1>
            <p class="subheading">Join KeySpace and get started.</p>

<?php if ($problem): ?>
            <?= notice('error', $problem) ?>
<?php endif; ?>

            <form class="ks-form ks-form--tight" action="register.php" method="post" novalidate data-form="register">
                <?= csrf_field() ?>

                <div class="field">
                    <label for="full_name">Full name</label>
                    <input id="full_name" name="full_name" type="text" maxlength="60"
                           placeholder="Enter your full name" autocomplete="name"
                           value="<?= h($fullName) ?>"<?= invalid_attrs($errors, 'full_name') ?>>
                    <?= error_text($errors, 'full_name') ?>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" maxlength="120"
                           placeholder="name@example.com" autocomplete="email"
                           value="<?= h($email) ?>"<?= invalid_attrs($errors, 'email') ?>>
                    <?= error_text($errors, 'email') ?>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="secret">
                        <input id="password" name="password" type="password" maxlength="72"
                               placeholder="Create a secure password" autocomplete="new-password"<?= invalid_attrs($errors, 'password') ?>>
                        <button type="button" class="secret__toggle" data-toggle="password" aria-label="Show password">Show</button>
                    </div>
                    <?= error_text($errors, 'password') ?>
                    <p class="hint" id="password-hint">8+ characters with uppercase, lowercase, a number, and a symbol.</p>
                    <ul class="rules" data-rules-for="password" aria-hidden="true">
                        <li data-rule="length">8+ characters</li>
                        <li data-rule="upper">Uppercase</li>
                        <li data-rule="lower">Lowercase</li>
                        <li data-rule="number">Number</li>
                        <li data-rule="symbol">Symbol</li>
                    </ul>
                </div>

                <div class="field">
                    <label for="confirm_password">Confirm password</label>
                    <div class="secret">
                        <input id="confirm_password" name="confirm_password" type="password" maxlength="72"
                               placeholder="Re-enter your password" autocomplete="new-password"<?= invalid_attrs($errors, 'confirm_password') ?>>
                        <button type="button" class="secret__toggle" data-toggle="confirm_password" aria-label="Show password">Show</button>
                    </div>
                    <?= error_text($errors, 'confirm_password') ?>
                </div>

                <button class="cta" type="submit">Create account <span aria-hidden="true">&rarr;</span></button>
            </form>

            <p class="switch">Already have an account? <a href="login.php">Log in</a></p>
<?php require __DIR__ . '/partials/bottom.php'; ?>
