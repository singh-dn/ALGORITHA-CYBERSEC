<!doctype html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title><?= $signedIn ? 'Enquiries dashboard' : 'Dashboard sign-in' ?> | <?= e($config['name']) ?></title>
    <link rel="icon" href="<?= e(asset('favicon.ico')) ?>">
    <link rel="stylesheet" href="<?= e(asset('dashboard.css')) ?>">
</head>
<body>
<header class="dashboard-bar">
    <div class="dashboard-shell dashboard-bar-inner">
        <a class="dashboard-brand" href="/" aria-label="Algoritha public website">
            <img src="<?= e(asset('algoritha.png')) ?>" alt="Algoritha" width="600" height="104">
        </a>
        <?php if ($signedIn): ?>
            <form class="dashboard-signout" action="/admin/" method="post">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <button type="submit" name="action" value="sign-out">Sign out</button>
            </form>
        <?php endif; ?>
    </div>
</header>
<main class="dashboard-shell<?= $signedIn ? '' : ' dashboard-login-shell' ?>">
    <?php if ($signedIn): ?>
        <?php view('dashboard/index', compact('services', 'csrf', 'error', 'report', 'filters', 'enquiryId')); ?>
    <?php else: ?>
        <section class="dashboard-panel dashboard-login" aria-labelledby="sign-in-title">
            <h1 id="sign-in-title">Enquiries dashboard</h1>
            <p>Sign in to review website enquiries.</p>
            <?php if ($error !== ''): ?><p class="dashboard-notice" role="alert"><?= e($error) ?></p><?php endif; ?>
            <form class="dashboard-login-form" action="/admin/" method="post">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="action" value="sign-in">
                <label for="dashboard-user">Username</label>
                <input id="dashboard-user" name="username" type="text" autocomplete="username" maxlength="160" required>
                <label for="dashboard-password">Password</label>
                <input id="dashboard-password" name="password" type="password" autocomplete="current-password" maxlength="1024" required>
                <button class="dashboard-button" type="submit">Sign in</button>
            </form>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
