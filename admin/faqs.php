<?php
/**
 * ============================================================
 * FAQ MANAGEMENT
 * ============================================================
 * Add / edit / delete frequently asked questions shown on the public site.
 */

require_once __DIR__ . '/includes/bootstrap.php';
requireAdminLogin();

$editing   = null;
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['form_action'] ?? '';

    if ($action === 'save') {
        $id       = (int) ($_POST['id'] ?? 0);
        $question = cleanInput($_POST['question'] ?? '');
        $answer   = cleanInput($_POST['answer'] ?? '');

        if ($question === '' || $answer === '') {
            $formError = 'Both question and answer are required.';
        } else {
            if ($id > 0) {
                $faqModel->update($id, $question, $answer);
                setFlash('success', 'FAQ updated.');
            } else {
                $faqModel->create($question, $answer);
                setFlash('success', 'FAQ added.');
            }
            header('Location: faqs.php');
            exit;
        }
    }

    if ($action === 'delete') {
        $faqModel->delete((int) ($_POST['id'] ?? 0));
        setFlash('success', 'FAQ deleted.');
        header('Location: faqs.php');
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editing = $faqModel->find((int) $_GET['id']);
}
$showForm = isset($_GET['action']) && in_array($_GET['action'], ['add', 'edit'], true);
$faqs     = $faqModel->getAll();

$pageTitle  = 'FAQs';
$activeMenu = 'faqs';
require __DIR__ . '/includes/header.php';
?>

<?= renderFlash() ?>

<?php if ($showForm): ?>
  <div class="panel">
    <h2><?= $editing ? 'Edit FAQ' : 'Add New FAQ' ?></h2>
    <?php if ($formError): ?><div class="alert alert--error"><?= e($formError) ?></div><?php endif; ?>

    <form method="POST" action="faqs.php" class="admin-form">
      <?= csrfField() ?>
      <input type="hidden" name="form_action" value="save">
      <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

      <div class="form-group">
        <label>Question *</label>
        <input type="text" name="question" required value="<?= e($editing['question'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Answer *</label>
        <textarea name="answer" rows="4" required><?= e($editing['answer'] ?? '') ?></textarea>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn--primary"><?= $editing ? 'Update FAQ' : 'Add FAQ' ?></button>
        <a href="faqs.php" class="btn btn--outline">Cancel</a>
      </div>
    </form>
  </div>
<?php else: ?>
  <div class="panel-header">
    <a href="faqs.php?action=add" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Add FAQ</a>
  </div>

  <div class="faq-admin-list">
    <?php if (empty($faqs)): ?>
      <p class="table-empty">No FAQs yet.</p>
    <?php endif; ?>
    <?php foreach ($faqs as $faq): ?>
      <div class="faq-admin-item">
        <div>
          <h4><?= e($faq['question']) ?></h4>
          <p><?= e($faq['answer']) ?></p>
        </div>
        <div class="table-actions">
          <a href="faqs.php?action=edit&id=<?= $faq['id'] ?>" class="icon-link" title="Edit"><i class="fa-solid fa-pen"></i></a>
          <form method="POST" action="faqs.php" class="inline-form" onsubmit="return confirm('Delete this FAQ?');">
            <?= csrfField() ?>
            <input type="hidden" name="form_action" value="delete">
            <input type="hidden" name="id" value="<?= $faq['id'] ?>">
            <button type="submit" class="icon-link icon-link--danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
