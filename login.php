<?php
/*
 * login.php
 * "Welcome back" page. Validates the email and password, checks them
 * against the accounts table, then signs the user in.
 */

declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
guest_only();

$email   = '';
$errors  = [];
$problem = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = mb_strtolower(trim(input('email')));
    $password = input('password'); // passwords are never trimmed

    if (!csrf_is_valid()) {
        $problem = 'Your session expired. Please try again.';
    } else {
        if ($message = check_email($email)) {
            $errors['email'] = $message;
        }
        if ($password === '') {
            $errors['password'] = 'Please enter your password.';
        }

        if ($errors) {
            $problem = 'Please fix the highlighted fields.';
        } else {
            $account = find_user_by_email($email);

            if ($account && password_verify($password, $account['password_hash'])) {
                sign_in($account);
                touch_last_login((int) $account['user_id']);
                flash('success', 'Login successful. Welcome back, ' . $account['full_name'] . '!');
                go_to('dashboard.php');
            }

            // One message for both cases so emails can't be guessed.
            $problem = 'The email or password you entered is incorrect.';
        }
    }
}

$title = 'Log in';
require __DIR__ . '/partials/top.php';
?>
            <p class="eyebrow">Account access</p>
            <h1 class="heading">Welcome back</h1>
            <p class="subheading">Enter your details to access your account.</p>

<?php if ($problem): ?>
            <?= notice('error', $problem) ?>
<?php endif; ?>

            <form class="ks-form" action="login.php" method="post" novalidate data-form="login">
                <?= csrf_field() ?>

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
                               placeholder="Enter your password" autocomplete="current-password"<?= invalid_attrs($errors, 'password') ?>>
                        <button type="button" class="secret__toggle" data-toggle="password" aria-label="Show password">Show</button>
                    </div>
                    <?= error_text($errors, 'password') ?>
                </div>

                <button class="cta" type="submit">Log in <span aria-hidden="true">&rarr;</span></button>
            </form>

            <p class="switch">Don&rsquo;t have an account? <a href="register.php">Create one</a></p>
<?php require __DIR__ . '/partials/bottom.php'; ?>
