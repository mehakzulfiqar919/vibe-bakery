<?php
/**
 * ============================================================
 * ABOUT US MANAGEMENT
 * ============================================================
 * Edit story/mission/vision text, owner name, and owner image —
 * all stored in the `settings` key/value table.
 */

require_once __DIR__ . '/includes/bootstrap.php';
requireAdminLogin();

$uploadDir = __DIR__ . '/../uploads/about';
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $data = [
        'about_title'      => cleanInput($_POST['about_title'] ?? ''),
        'about_story'      => cleanInput($_POST['about_story'] ?? ''),
        'about_owner_name' => cleanInput($_POST['about_owner_name'] ?? ''),
        'about_mission'    => cleanInput($_POST['about_mission'] ?? ''),
        'about_vision'     => cleanInput($_POST['about_vision'] ?? ''),
    ];

    try {
        if (!empty($_FILES['about_owner_image']['name'])) {
            $filename = handleImageUpload($_FILES['about_owner_image'], $uploadDir);
            $old = $settingsModel->get('about_owner_image');
            $data['about_owner_image'] = $filename;
            deleteUploadedFile($uploadDir, $old);
        }

        $settingsModel->setMany($data);
        setFlash('success', 'About Us content updated.');
        header('Location: about.php');
        exit;
    } catch (Exception $ex) {
        $formError = $ex->getMessage();
    }
}

$settings = $settingsModel->getAll();

$pageTitle  = 'About Us';
$activeMenu = 'about';
require __DIR__ . '/includes/header.php';
?>

<?= renderFlash() ?>

<div class="panel">
  <?php if ($formError): ?><div class="alert alert--error"><?= e($formError) ?></div><?php endif; ?>

  <form method="POST" action="about.php" enctype="multipart/form-data" class="admin-form">
    <?= csrfField() ?>

    <div class="form-group">
      <label>About Section Title</label>
      <input type="text" name="about_title" value="<?= e($settings['about_title'] ?? '') ?>">
    </div>

    <div class="form-group">
      <label>Bakery Story</label>
      <textarea name="about_story" rows="5"><?= e($settings['about_story'] ?? '') ?></textarea>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Mission</label>
        <textarea name="about_mission" rows="2"><?= e($settings['about_mission'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Vision</label>
        <textarea name="about_vision" rows="2"><?= e($settings['about_vision'] ?? '') ?></textarea>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Owner Name</label>
        <input type="text" name="about_owner_name" value="<?= e($settings['about_owner_name'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Owner Image</label>
        <input type="file" name="about_owner_image" accept="image/jpeg,image/png,image/webp,image/gif">
        <?php if (!empty($settings['about_owner_image'])): ?>
          <img src="../uploads/about/<?= e($settings['about_owner_image']) ?>" class="image-preview" alt="">
        <?php endif; ?>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn--primary">Save Changes</button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
