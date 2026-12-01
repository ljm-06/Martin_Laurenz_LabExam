<?php
/*
 * dashboard.php
 * Members-only page shown after a successful login.
 */

declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';

$user = current_user();
if ($user === null) {
    flash('error', 'Please log in to open your space.');
    go_to('login.php');
}

$initials = '';
foreach (array_slice(preg_split('/\s+/u', $user['name']), 0, 2) as $part) {
    $initials .= mb_strtoupper(mb_substr($part, 0, 1));
}

$title = 'Your space';
require __DIR__ . '/partials/top.php';
?>
            <p class="eyebrow">Signed in</p>
            <h1 class="heading">Hello, <?= h($user['name']) ?></h1>
            <p class="subheading">Your digital space is ready.</p>

            <div class="profile">
                <span class="profile__avatar" aria-hidden="true"><?= h($initials) ?></span>
                <div>
                    <p class="profile__name"><?= h($user['name']) ?></p>
                    <p class="profile__email"><?= h($user['email']) ?></p>
                </div>
            </div>

            <form action="logout.php" method="post">
                <?= csrf_field() ?>
                <button class="cta cta--ghost" type="submit">Log out</button>
            </form>
<?php require __DIR__ . '/partials/bottom.php'; ?>
