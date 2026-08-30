<?php
/**
 * ============================================================
 * PRODUCT MANAGEMENT
 * ============================================================
 * Handles: list all products, add new, edit existing, delete,
 * toggle stock status, toggle featured — all with CSRF checks
 * and validated/sanitized input via prepared statements.
 */

require_once __DIR__ . '/includes/bootstrap.php';
requireAdminLogin();

$uploadDir = __DIR__ . '/../uploads/products';
$editing   = null;
$formError = '';

// ---------------- HANDLE POST ACTIONS ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['form_action'] ?? '';

    if ($action === 'save') {
        $id           = (int) ($_POST['id'] ?? 0);
        $categoryId   = (int) ($_POST['category_id'] ?? 0);
        $name         = cleanInput($_POST['name'] ?? '');
        $description  = cleanInput($_POST['description'] ?? '');
        $price        = (float) ($_POST['price'] ?? 0);
        $weights      = cleanInput($_POST['weights'] ?? '');
        $badge        = cleanInput($_POST['badge'] ?? '');
        $stockStatus  = ($_POST['stock_status'] ?? 'available') === 'out_of_stock' ? 'out_of_stock' : 'available';
        $isFeatured   = isset($_POST['is_featured']) ? 1 : 0;

        // ---- Validation ----
        if ($name === '' || $categoryId <= 0 || $price < 0) {
            $formError = 'Please fill in a valid product name, category, and price.';
        } else {
            $data = [
                'category_id'  => $categoryId,
                'name'         => $name,
                'description'  => $description,
                'price'        => $price,
                'weights'      => $weights,
                'badge'        => $badge,
                'stock_status' => $stockStatus,
                'is_featured'  => $isFeatured,
                'image'        => '', // set below only when creating new
            ];

            try {
                if ($id > 0) {
                    // ----- UPDATE existing product -----
                    $productModel->update($id, $data);

                    // Optional new image upload
                    if (!empty($_FILES['image']['name'])) {
                        $filename = handleImageUpload($_FILES['image'], $uploadDir);
                        $old = $productModel->find($id)['image'] ?? null;
                        $productModel->updateImage($id, $filename);
                        deleteUploadedFile($uploadDir, $old);
                    }
                    setFlash('success', 'Product updated successfully.');
                } else {
                    // ----- CREATE new product -----
                    if (empty($_FILES['image']['name'])) {
                        $formError = 'Please upload a product image.';
                    } else {
                        $filename = handleImageUpload($_FILES['image'], $uploadDir);
                        $data['image'] = $filename;
                        $productModel->create($data);
                        setFlash('success', 'Product added successfully.');
                    }
                }

                if ($formError === '') {
                    header('Location: products.php');
                    exit;
                }
            } catch (Exception $ex) {
                $formError = $ex->getMessage();
            }
        }
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $product = $productModel->find($id);
        if ($product) {
            deleteUploadedFile($uploadDir, $product['image']);
            $productModel->delete($id);
            setFlash('success', 'Product deleted.');
        }
        header('Location: products.php');
        exit;
    }

    if ($action === 'toggle_stock') {
        $productModel->toggleStock((int) ($_POST['id'] ?? 0));
        header('Location: products.php');
        exit;
    }

    if ($action === 'toggle_featured') {
        $productModel->toggleFeatured((int) ($_POST['id'] ?? 0));
        header('Location: products.php');
        exit;
    }
}

// ---------------- LOAD DATA FOR VIEW ----------------
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editing = $productModel->find((int) $_GET['id']);
}
$showForm   = isset($_GET['action']) && in_array($_GET['action'], ['add', 'edit'], true);
$products   = $productModel->getAll();
$categories = $categoryModel->getAll();

$pageTitle  = 'Products';
$activeMenu = 'products';
require __DIR__ . '/includes/header.php';
?>

<?= renderFlash() ?>

<?php if ($showForm): ?>
  <!-- ============ ADD / EDIT PRODUCT FORM ============ -->
  <div class="panel">
    <h2><?= $editing ? 'Edit Product' : 'Add New Product' ?></h2>

    <?php if ($formError): ?><div class="alert alert--error"><?= e($formError) ?></div><?php endif; ?>

    <form method="POST" action="products.php" enctype="multipart/form-data" class="admin-form">
      <?= csrfField() ?>
      <input type="hidden" name="form_action" value="save">
      <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

      <div class="form-row">
        <div class="form-group">
          <label>Product Name *</label>
          <input type="text" name="name" required value="<?= e($editing['name'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Category *</label>
          <select name="category_id" required>
            <option value="">Select category</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= (($editing['category_id'] ?? null) == $cat['id']) ? 'selected' : '' ?>>
                <?= e($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="3"><?= e($editing['description'] ?? '') ?></textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Price (Rs.) *</label>
          <input type="number" name="price" step="0.01" min="0" required value="<?= e((string) ($editing['price'] ?? '')) ?>">
        </div>
        <div class="form-group">
          <label>Weight / Size Options</label>
          <input type="text" name="weights" placeholder="e.g. 1 lb, 2 lb, 3 lb" value="<?= e($editing['weights'] ?? '') ?>">
          <small>Comma-separated list shown to customers.</small>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Badge (optional)</label>
          <input type="text" name="badge" placeholder="e.g. Bestseller, New" value="<?= e($editing['badge'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Stock Status</label>
          <select name="stock_status">
            <option value="available" <?= (($editing['stock_status'] ?? 'available') === 'available') ? 'selected' : '' ?>>Available</option>
            <option value="out_of_stock" <?= (($editing['stock_status'] ?? '') === 'out_of_stock') ? 'selected' : '' ?>>Out of Stock</option>
          </select>
        </div>
      </div>

      <div class="form-group form-group--checkbox">
        <label>
          <input type="checkbox" name="is_featured" <?= !empty($editing['is_featured']) ? 'checked' : '' ?>>
          Show as Featured Product
        </label>
      </div>

      <div class="form-group">
        <label>Product Image <?= $editing ? '(leave empty to keep current)' : '*' ?></label>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
        <?php if (!empty($editing['image'])): ?>
          <img src="../uploads/products/<?= e($editing['image']) ?>" alt="" class="image-preview">
        <?php endif; ?>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn--primary"><?= $editing ? 'Update Product' : 'Add Product' ?></button>
        <a href="products.php" class="btn btn--outline">Cancel</a>
      </div>
    </form>
  </div>
<?php else: ?>
  <!-- ============ PRODUCT LIST ============ -->
  <div class="panel-header">
    <a href="products.php?action=add" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Add Product</a>
  </div>

  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Featured</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($products)): ?>
          <tr><td colspan="7" class="table-empty">No products yet. Click "Add Product" to create your first one.</td></tr>
        <?php endif; ?>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><img src="../uploads/products/<?= e($p['image']) ?>" alt="" class="table-thumb"></td>
            <td><?= e($p['name']) ?></td>
            <td><?= e($p['category_name']) ?></td>
            <td>Rs. <?= number_format((float) $p['price']) ?></td>
            <td>
              <form method="POST" action="products.php" class="inline-form">
                <?= csrfField() ?>
                <input type="hidden" name="form_action" value="toggle_stock">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button type="submit" class="badge-toggle badge-toggle--<?= $p['stock_status'] === 'available' ? 'ok' : 'off' ?>">
                  <?= $p['stock_status'] === 'available' ? 'Available' : 'Out of Stock' ?>
                </button>
              </form>
            </td>
            <td>
              <form method="POST" action="products.php" class="inline-form">
                <?= csrfField() ?>
                <input type="hidden" name="form_action" value="toggle_featured">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button type="submit" class="badge-toggle badge-toggle--<?= $p['is_featured'] ? 'star' : 'muted' ?>">
                  <i class="fa-solid fa-star"></i>
                </button>
              </form>
            </td>
            <td class="table-actions">
              <a href="products.php?action=edit&id=<?= $p['id'] ?>" class="icon-link" title="Edit"><i class="fa-solid fa-pen"></i></a>
              <form method="POST" action="products.php" class="inline-form" onsubmit="return confirm('Delete this product? This cannot be undone.');">
                <?= csrfField() ?>
                <input type="hidden" name="form_action" value="delete">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button type="submit" class="icon-link icon-link--danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
