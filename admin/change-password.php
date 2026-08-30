<?php
/**
 * ============================================================
 * CHANGE PASSWORD
 * ============================================================
 * The proper, permanent way to change your admin password —
 * works the same on localhost and on a live/deployed server.
 * Requires being logged in AND typing your current password
 * correctly, so nobody who isn't already logged in can use this.
 */

require_once __DIR__ . '/includes/bootstrap.php';
requireAdminLogin();

$formError = '';
$formSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword     = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Re-check the current password against the database — this is
    // what stops someone who merely has an open/unlocked browser
    // session from changing the password without knowing it.
    $currentAdmin = $adminModel->findById((int) $_SESSION['admin_id']);
    $stmt = $db->prepare('SELECT password_hash FROM admins WHERE id = ?');
    $stmt->execute([$_SESSION['admin_id']]);
    $storedHash = $stmt->fetchColumn();

    if (!$storedHash || !password_verify($currentPassword, $storedHash)) {
        $formError = 'Your current password is incorrect.';
    } elseif (strlen($newPassword) < 6) {
        $formError = 'New password should be at least 6 characters.';
    } elseif ($newPassword !== $confirmPassword) {
        $formError = 'New password and confirmation do not match.';
    } else {
        $adminModel->updatePassword((int) $_SESSION['admin_id'], $newPassword);
        $formSuccess = true;
    }
}

$pageTitle  = 'Change Password';
$activeMenu = 'change-password';
require __DIR__ . '/includes/header.php';
?>

<div class="panel" style="max-width:520px;">
  <h2>Change Your Password</h2>

  <?php if ($formSuccess): ?>
    <div class="alert alert--success">Password updated successfully. Use your new password next time you log in.</div>
  <?php endif; ?>
  <?php if ($formError): ?>
    <div class="alert alert--error"><?= e($formError) ?></div>
  <?php endif; ?>

  <form method="POST" action="change-password.php" class="admin-form">
    <?= csrfField() ?>

    <div class="form-group">
      <label>Current Password *</label>
      <input type="password" name="current_password" required autocomplete="current-password">
    </div>

    <div class="form-group">
      <label>New Password *</label>
      <input type="password" name="new_password" required minlength="6" autocomplete="new-password">
    </div>

    <div class="form-group">
      <label>Confirm New Password *</label>
      <input type="password" name="confirm_password" required minlength="6" autocomplete="new-password">
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn--primary">Update Password</button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
