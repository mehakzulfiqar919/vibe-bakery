<?php
/**
 * ============================================================
 * CREATE ADMIN PASSWORD — YOU choose it, once
 * ============================================================
 * This is a form where YOU type your own username and password
 * the FIRST time you set up the site.
 *
 * HOW TO USE:
 *  1. Visit this file in your browser (only works while no admin
 *     account exists yet):
 *     http://localhost/vibe-baker-standard/admin/create-password.php
 *  2. Type whatever username and password YOU want.
 *  3. Submit — it saves a securely hashed version to the database
 *     (the real password is never stored anywhere, only a one-way
 *     hash that can't be reversed).
 *  4. Log in at admin/login.php with what you just typed.
 *
 * SELF-LOCKING: once an admin account exists, this page refuses
 * to create or overwrite anything — it just shows a locked message
 * and a link to the login page. This means even if this file stays
 * on a live server after setup, nobody can use it to hijack your
 * account or silently change your password. To set a different
 * password later, delete the existing row in the `admins` table via
 * phpMyAdmin first, then reload this page.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
secureSessionStart();

$db = getDB();
$message = '';
$success = false;

/**
 * SAFETY LOCK: once an admin account already exists, this page
 * refuses to run again — so even if this file is left on a live
 * server, nobody (including you, accidentally) can use it to
 * silently overwrite the real admin account. If you genuinely
 * want to set a new password later, you'll see instructions below
 * instead of the form.
 */
$existingAdminCount = (int) $db->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$isLocked = $existingAdminCount > 0;

if ($isLocked && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Extra safety: even a crafted POST request can't bypass the lock.
    $_SERVER['REQUEST_METHOD'] = 'GET';
}

if (!$isLocked && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $username = cleanInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($username === '' || $password === '') {
        $message = 'Please enter both a username and a password.';
    } elseif (strlen($password) < 6) {
        $message = 'Password should be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $message = 'Password and confirmation do not match.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        // Safe to insert directly — the lock above guarantees this
        // code only ever runs while the admins table is still empty.
        $stmt = $db->prepare('INSERT INTO admins (username, password_hash, full_name) VALUES (?, ?, ?)');
        $stmt->execute([$username, $hash, $username]);

        $success = true;
        $message = 'Your admin account is ready. You can log in now with the username and password you just set.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Set Admin Password — Vibe Baker</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="login-page">
  <div class="login-card">
    <div class="login-card__brand">
      <span>🔑</span>
      <h1>Set Your Admin Password</h1>
      <p>Choose your own username & password — only you will know it</p>
    </div>

    <?php if ($message): ?>
      <div class="alert alert--<?= $success ? 'success' : 'error' ?>"><?= e($message) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <a href="login.php" class="btn btn--primary btn--block">Go to Login</a>
    <?php elseif ($isLocked): ?>
      <div class="alert alert--error">
        An admin account already exists, so this page is locked for security — it won't overwrite your existing login.
      </div>
      <p style="text-align:center;font-size:0.85rem;color:#7A6360;margin-top:14px;">
        To change your password, open phpMyAdmin → <code>vibe_baker</code> → <code>admins</code> table and delete the existing row, then reload this page to set a new one.
      </p>
      <a href="login.php" class="btn btn--outline btn--block" style="margin-top:16px;">Go to Login</a>
    <?php else: ?>
      <form method="POST" action="create-password.php" class="login-form">
        <?= csrfField() ?>
        <div class="form-group">
          <label for="username">Choose a Username</label>
          <input type="text" id="username" name="username" required autofocus>
        </div>
        <div class="form-group">
          <label for="password">Choose a Password</label>
          <input type="password" id="password" name="password" required minlength="6">
        </div>
        <div class="form-group">
          <label for="confirm_password">Confirm Password</label>
          <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
        </div>
        <button type="submit" class="btn btn--primary btn--block">Save My Login</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
