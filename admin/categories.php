<?php
/**
 * ============================================================
 * CATEGORY MANAGEMENT
 * ============================================================
 * Add / edit / delete categories, plus drag-to-reorder which
 * controls display order on the public menu filter tabs.
 */

require_once __DIR__ . '/includes/bootstrap.php';
requireAdminLogin();

$editing   = null;
$formError = '';

function slugify(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['form_action'] ?? '';

    if ($action === 'save') {
        $id   = (int) ($_POST['id'] ?? 0);
        $name = cleanInput($_POST['name'] ?? '');
        $slug = slugify($name);

        if ($name === '') {
            $formError = 'Category name is required.';
        } elseif ($categoryModel->slugExists($slug, $id ?: null)) {
            $formError = 'A category with a similar name already exists.';
        } else {
            if ($id > 0) {
                $categoryModel->update($id, $name, $slug);
                setFlash('success', 'Category updated.');
            } else {
                $categoryModel->create($name, $slug);
                setFlash('success', 'Category added.');
            }
            header('Location: categories.php');
            exit;
        }
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $categoryModel->delete($id); // products in this category cascade-delete too
        setFlash('success', 'Category deleted (and any products in it).');
        header('Location: categories.php');
        exit;
    }

    if ($action === 'reorder') {
        $orderedIds = json_decode($_POST['order'] ?? '[]', true);
        if (is_array($orderedIds)) {
            $categoryModel->reorder($orderedIds);
        }
        echo json_encode(['ok' => true]);
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editing = $categoryModel->find((int) $_GET['id']);
}
$showForm   = isset($_GET['action']) && in_array($_GET['action'], ['add', 'edit'], true);
$categories = $categoryModel->getAll();

$pageTitle  = 'Categories';
$activeMenu = 'categories';
require __DIR__ . '/includes/header.php';
?>

<?= renderFlash() ?>

<?php if ($showForm): ?>
  <div class="panel">
    <h2><?= $editing ? 'Edit Category' : 'Add New Category' ?></h2>
    <?php if ($formError): ?><div class="alert alert--error"><?= e($formError) ?></div><?php endif; ?>

    <form method="POST" action="categories.php" class="admin-form">
      <?= csrfField() ?>
      <input type="hidden" name="form_action" value="save">
      <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

      <div class="form-group">
        <label>Category Name *</label>
        <input type="text" name="name" required value="<?= e($editing['name'] ?? '') ?>" placeholder="e.g. Birthday Cakes">
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn--primary"><?= $editing ? 'Update Category' : 'Add Category' ?></button>
        <a href="categories.php" class="btn btn--outline">Cancel</a>
      </div>
    </form>
  </div>
<?php else: ?>
  <div class="panel-header">
    <a href="categories.php?action=add" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Add Category</a>
  </div>

  <p class="hint"><i class="fa-solid fa-arrows-up-down"></i> Drag rows by the handle to reorder how categories appear on the public menu.</p>

  <div class="table-wrap">
    <table class="admin-table" id="categoryTable">
      <thead><tr><th></th><th>Name</th><th>Slug</th><th>Products</th><th>Actions</th></tr></thead>
      <tbody id="categorySortable">
        <?php if (empty($categories)): ?>
          <tr><td colspan="5" class="table-empty">No categories yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($categories as $cat):
          $stmt = $db->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
          $stmt->execute([$cat['id']]);
          $productCount = $stmt->fetchColumn();
        ?>
          <tr data-id="<?= $cat['id'] ?>">
            <td class="drag-handle"><i class="fa-solid fa-grip-vertical"></i></td>
            <td><?= e($cat['name']) ?></td>
            <td><code><?= e($cat['slug']) ?></code></td>
            <td><?= $productCount ?></td>
            <td class="table-actions">
              <a href="categories.php?action=edit&id=<?= $cat['id'] ?>" class="icon-link" title="Edit"><i class="fa-solid fa-pen"></i></a>
              <form method="POST" action="categories.php" class="inline-form" onsubmit="return confirm('Delete this category? Products inside it will also be deleted.');">
                <?= csrfField() ?>
                <input type="hidden" name="form_action" value="delete">
                <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                <button type="submit" class="icon-link icon-link--danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <script>
    // Simple native drag-to-reorder for the category table (no external library)
    (function () {
      const tbody = document.getElementById('categorySortable');
      if (!tbody) return;
      let dragEl = null;

      tbody.querySelectorAll('tr').forEach(row => {
        row.setAttribute('draggable', 'true');
        row.addEventListener('dragstart', () => { dragEl = row; row.classList.add('dragging'); });
        row.addEventListener('dragend', () => {
          row.classList.remove('dragging');
          saveOrder();
        });
      });

      tbody.addEventListener('dragover', (e) => {
        e.preventDefault();
        const after = [...tbody.querySelectorAll('tr:not(.dragging)')].find(row => {
          const box = row.getBoundingClientRect();
          return e.clientY < box.top + box.height / 2;
        });
        if (after) tbody.insertBefore(dragEl, after);
        else tbody.appendChild(dragEl);
      });

      function saveOrder() {
        const ids = [...tbody.querySelectorAll('tr')].map(r => r.dataset.id);
        const formData = new FormData();
        formData.append('csrf_token', '<?= csrfToken() ?>');
        formData.append('form_action', 'reorder');
        formData.append('order', JSON.stringify(ids));
        fetch('categories.php', { method: 'POST', body: formData });
      }
    })();
  </script>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
