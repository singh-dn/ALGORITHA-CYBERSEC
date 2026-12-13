<?php if (!isset($change,$csrf)) { http_response_code(403); exit; } ?>
<main class="entry">
  <section class="intro" aria-label="Algoritha workspace">
    <img class="logo" src="algoritha.png" alt="Algoritha">
    <div class="introText">
      <p class="cap">The Algoritha workspace</p>
      <h2>Every enquiry.<br>One clear view.</h2>
      <p class="lead">Review enquiries from across your website and find the details you need to follow up.</p>
      <ul>
        <li><svg viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 4 16 4 16 0V5M4 12c0 4 16 4 16 0"/></svg>All website enquiries in one place</li>
        <li><svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>Search by contact, service or date</li>
        <li><svg viewBox="0 0 24 24"><path d="M12 3v13m-6-6 6 6 6-6M4 21h16"/></svg>Download filtered CSV reports</li>
      </ul>
    </div>
    <div class="watermark" aria-hidden="true">algoritha</div>
  </section>
  <section class="entrySide" aria-labelledby="welcome">
    <a class="back" href="https://algoritha.in/"><svg viewBox="0 0 24 24"><path d="M21 12H3m8-8-8 8 8 8"/></svg>Back to website</a>
    <div class="accessBox">
      <div class="lock"><svg viewBox="0 0 24 24"><rect x="3.5" y="10" width="17" height="12" rx="2.5"/><path d="M7 10V7a5 5 0 0 1 10 0v3M12 15v2"/></svg></div>
      <p class="cap">Admin access</p>
      <h1 id="welcome"><?= $change ? 'Set your password.' : 'Welcome back.' ?></h1>
      <p class="hint"><?= $change ? 'Choose a new password of at least 14 characters to open your workspace.' : 'Sign in with your Algoritha admin account.' ?></p>
      <form id="signIn" action="index.php" method="post">
        <input type="hidden" name="csrf" value="<?= $csrf ?>">
        <input type="hidden" name="action" value="<?= $change ? 'change' : 'login' ?>">
        <?php if (!$change): ?>
          <label for="loginId">Login ID</label>
          <input id="loginId" name="username" type="text" inputmode="email" autocapitalize="none" spellcheck="false" placeholder="Enter your login ID" value="<?= htmlspecialchars(field('username'),ENT_QUOTES,'UTF-8') ?>" autocomplete="username" maxlength="120" required>
        <?php else: ?>
          <input name="username" type="hidden" value="<?= ADMIN_ID ?>" autocomplete="username">
        <?php endif ?>
        <label for="pwd"><?= $change ? 'New password' : 'Password' ?></label>
        <div class="pwdBox">
          <input id="pwd" name="password" type="password" autocomplete="<?= $change ? 'new-password' : 'current-password' ?>" required <?= $change ? 'minlength="14"' : '' ?> maxlength="<?= $change ? 72 : 128 ?>" placeholder="<?= $change ? 'At least 14 characters' : 'Enter your password' ?>">
          <button class="reveal" type="button" aria-label="Show password" aria-pressed="false"><svg viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="M3 3l18 18"/></svg></button>
        </div>
        <?php if ($change): ?>
          <label for="confirm">Confirm password</label>
          <input type="password" id="confirm" name="confirm" autocomplete="new-password" required minlength="14" maxlength="72" placeholder="Enter it again">
        <?php endif ?>
        <p class="error" role="alert" <?= $error ? '' : 'hidden' ?>><?= htmlspecialchars($error,ENT_QUOTES,'UTF-8') ?></p>
        <button type="submit" class="primary"><svg viewBox="0 0 24 24"><rect x="3.5" y="10" width="17" height="12" rx="2.5"/><path d="M7 10V7a5 5 0 0 1 10 0v3M12 15v2"/></svg><?= $change ? 'Save and open workspace' : 'Sign in to workspace' ?></button>
      </form>
      <p class="restricted"><svg viewBox="0 0 24 24"><path d="M12 2 3.5 6v6q0 6 8.5 10 8.5-4 8.5-10V6L12 2Z M8.5 12l2.4 2.4 4.8-5"/></svg>Restricted to Algoritha administrators.</p>
    </div>
  </section>
</main>
