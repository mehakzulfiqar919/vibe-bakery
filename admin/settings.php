<?php
/**
 * ============================================================
 * WEBSITE SETTINGS
 * ============================================================
 * Bakery name, logo, favicon, footer text, copyright text.
 */

require_once __DIR__ . '/includes/bootstrap.php';
requireAdminLogin();

$logoDir  = __DIR__ . '/../uploads/logo';
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $data = [
        'site_name'      => cleanInput($_POST['site_name'] ?? ''),
        'footer_text'    => cleanInput($_POST['footer_text'] ?? ''),
        'copyright_text' => cleanInput($_POST['copyright_text'] ?? ''),
    ];

    try {
        if (!empty($_FILES['logo']['name'])) {
            $filename = handleImageUpload($_FILES['logo'], $logoDir);
            $old = $settingsModel->get('logo');
            $data['logo'] = $filename;
            deleteUploadedFile($logoDir, $old);
        }
        if (!empty($_FILES['favicon']['name'])) {
            $filename = handleImageUpload($_FILES['favicon'], $logoDir, 1024 * 1024); // 1MB max for favicon
            $old = $settingsModel->get('favicon');
            $data['favicon'] = $filename;
            deleteUploadedFile($logoDir, $old);
        }

        $settingsModel->setMany($data);
        setFlash('success', 'Website settings updated.');
        header('Location: settings.php');
        exit;
    } catch (Exception $ex) {
        $formError = $ex->getMessage();
    }
}

$settings = $settingsModel->getAll();

$pageTitle  = 'Website Settings';
$activeMenu = 'settings';
require __DIR__ . '/includes/header.php';
?>

<?= renderFlash() ?>

<div class="panel">
  <?php if ($formError): ?><div class="alert alert--error"><?= e($formError) ?></div><?php endif; ?>

  <form method="POST" action="settings.php" enctype="multipart/form-data" class="admin-form">
    <?= csrfField() ?>

    <div class="form-group">
      <label>Bakery Name</label>
      <input type="text" name="site_name" value="<?= e($settings['site_name'] ?? '') ?>">
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Logo</label>
        <input type="file" name="logo" accept="image/jpeg,image/png,image/webp,image/gif">
        <?php if (!empty($settings['logo'])): ?>
          <img src="../uploads/logo/<?= e($settings['logo']) ?>" class="image-preview" alt="">
        <?php endif; ?>
      </div>
      <div class="form-group">
        <label>Favicon</label>
        <input type="file" name="favicon" accept="image/png,image/x-icon">
        <?php if (!empty($settings['favicon'])): ?>
          <img src="../uploads/logo/<?= e($settings['favicon']) ?>" class="image-preview image-preview--small" alt="">
        <?php endif; ?>
      </div>
    </div>

    <div class="form-group">
      <label>Footer Description Text</label>
      <textarea name="footer_text" rows="2"><?= e($settings['footer_text'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
      <label>Copyright Text</label>
      <input type="text" name="copyright_text" value="<?= e($settings['copyright_text'] ?? '') ?>">
      <small>Shown after the year in the footer, e.g. "2026 [this text]"</small>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn--primary">Save Changes</button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
