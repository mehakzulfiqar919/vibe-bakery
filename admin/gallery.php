<?php
/**
 * ============================================================
 * GALLERY MANAGEMENT
 * ============================================================
 * Upload new gallery images, edit captions, delete images.
 */

require_once __DIR__ . '/includes/bootstrap.php';
requireAdminLogin();

$uploadDir = __DIR__ . '/../uploads/gallery';
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['form_action'] ?? '';

    if ($action === 'upload') {
        $caption = cleanInput($_POST['caption'] ?? '');
        try {
            if (empty($_FILES['image']['name'])) {
                throw new Exception('Please choose an image to upload.');
            }
            $filename = handleImageUpload($_FILES['image'], $uploadDir);
            $galleryModel->create($filename, $caption);
            setFlash('success', 'Image uploaded to gallery.');
            header('Location: gallery.php');
            exit;
        } catch (Exception $ex) {
            $formError = $ex->getMessage();
        }
    }

    if ($action === 'update_caption') {
        $id      = (int) ($_POST['id'] ?? 0);
        $caption = cleanInput($_POST['caption'] ?? '');
        $galleryModel->updateCaption($id, $caption);
        setFlash('success', 'Caption updated.');
        header('Location: gallery.php');
        exit;
    }

    if ($action === 'delete') {
        $id   = (int) ($_POST['id'] ?? 0);
        $item = $galleryModel->find($id);
        if ($item) {
            deleteUploadedFile($uploadDir, $item['image']);
            $galleryModel->delete($id);
            setFlash('success', 'Image deleted.');
        }
        header('Location: gallery.php');
        exit;
    }
}

$images = $galleryModel->getAll();

$pageTitle  = 'Gallery';
$activeMenu = 'gallery';
require __DIR__ . '/includes/header.php';
?>

<?= renderFlash() ?>

<div class="panel">
  <h2>Upload New Image</h2>
  <?php if ($formError): ?><div class="alert alert--error"><?= e($formError) ?></div><?php endif; ?>

  <form method="POST" action="gallery.php" enctype="multipart/form-data" class="admin-form admin-form--inline">
    <?= csrfField() ?>
    <input type="hidden" name="form_action" value="upload">
    <div class="form-group">
      <label>Image *</label>
      <input type="file" name="image" required accept="image/jpeg,image/png,image/webp,image/gif">
    </div>
    <div class="form-group">
      <label>Caption</label>
      <input type="text" name="caption" placeholder="e.g. Chocolate Truffle Cake">
    </div>
    <button type="submit" class="btn btn--primary"><i class="fa-solid fa-upload"></i> Upload</button>
  </form>
</div>

<div class="gallery-admin-grid">
  <?php if (empty($images)): ?>
    <p class="table-empty">No gallery images yet. Upload your first one above.</p>
  <?php endif; ?>
  <?php foreach ($images as $img): ?>
    <div class="gallery-admin-item">
      <img src="../uploads/gallery/<?= e($img['image']) ?>" alt="<?= e($img['caption']) ?>">
      <form method="POST" action="gallery.php" class="gallery-admin-item__caption">
        <?= csrfField() ?>
        <input type="hidden" name="form_action" value="update_caption">
        <input type="hidden" name="id" value="<?= $img['id'] ?>">
        <input type="text" name="caption" value="<?= e($img['caption']) ?>" placeholder="Caption">
        <button type="submit" title="Save caption"><i class="fa-solid fa-check"></i></button>
      </form>
      <form method="POST" action="gallery.php" onsubmit="return confirm('Delete this image?');">
        <?= csrfField() ?>
        <input type="hidden" name="form_action" value="delete">
        <input type="hidden" name="id" value="<?= $img['id'] ?>">
        <button type="submit" class="btn btn--outline btn--sm btn--block"><i class="fa-solid fa-trash"></i> Delete</button>
      </form>
    </div>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
