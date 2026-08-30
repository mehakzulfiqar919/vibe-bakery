<?php
/**
 * ============================================================
 * HERO SECTION MANAGEMENT
 * ============================================================
 * Edit hero title, subtitle, background image, and both CTA buttons.
 */

require_once __DIR__ . '/includes/bootstrap.php';
requireAdminLogin();

$uploadDir = __DIR__ . '/../uploads/hero';
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $data = [
        'hero_title'     => cleanInput($_POST['hero_title'] ?? ''),
        'hero_subtitle'  => cleanInput($_POST['hero_subtitle'] ?? ''),
        'hero_cta1_text' => cleanInput($_POST['hero_cta1_text'] ?? ''),
        'hero_cta1_link' => cleanInput($_POST['hero_cta1_link'] ?? ''),
        'hero_cta2_text' => cleanInput($_POST['hero_cta2_text'] ?? ''),
        'hero_cta2_link' => cleanInput($_POST['hero_cta2_link'] ?? ''),
    ];

    try {
        if (!empty($_FILES['hero_image']['name'])) {
            $filename = handleImageUpload($_FILES['hero_image'], $uploadDir);
            $old = $settingsModel->get('hero_image');
            $data['hero_image'] = $filename;
            deleteUploadedFile($uploadDir, $old);
        }

        $settingsModel->setMany($data);
        setFlash('success', 'Hero section updated.');
        header('Location: hero.php');
        exit;
    } catch (Exception $ex) {
        $formError = $ex->getMessage();
    }
}

$settings = $settingsModel->getAll();

$pageTitle  = 'Hero Section';
$activeMenu = 'hero';
require __DIR__ . '/includes/header.php';
?>

<?= renderFlash() ?>

<div class="panel">
  <?php if ($formError): ?><div class="alert alert--error"><?= e($formError) ?></div><?php endif; ?>

  <form method="POST" action="hero.php" enctype="multipart/form-data" class="admin-form">
    <?= csrfField() ?>

    <div class="form-group">
      <label>Hero Title</label>
      <input type="text" name="hero_title" value="<?= e($settings['hero_title'] ?? '') ?>">
    </div>

    <div class="form-group">
      <label>Hero Subtitle</label>
      <textarea name="hero_subtitle" rows="3"><?= e($settings['hero_subtitle'] ?? '') ?></textarea>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Primary Button Text</label>
        <input type="text" name="hero_cta1_text" value="<?= e($settings['hero_cta1_text'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Primary Button Link</label>
        <input type="text" name="hero_cta1_link" value="<?= e($settings['hero_cta1_link'] ?? '') ?>" placeholder="#products">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Secondary Button Text</label>
        <input type="text" name="hero_cta2_text" value="<?= e($settings['hero_cta2_text'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Secondary Button Link</label>
        <input type="text" name="hero_cta2_link" value="<?= e($settings['hero_cta2_link'] ?? '') ?>" placeholder="#menu">
      </div>
    </div>

    <div class="form-group">
      <label>Hero Image</label>
      <input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp,image/gif">
      <?php if (!empty($settings['hero_image'])): ?>
        <img src="../uploads/hero/<?= e($settings['hero_image']) ?>" class="image-preview" alt="">
      <?php endif; ?>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn--primary">Save Changes</button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
