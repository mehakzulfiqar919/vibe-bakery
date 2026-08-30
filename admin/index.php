<?php
/**
 * ============================================================
 * DASHBOARD
 * ============================================================
 * Landing page after login — quick stats overview.
 */

require_once __DIR__ . '/includes/bootstrap.php';
requireAdminLogin();

$stats = [
    'products'   => (int) $db->query('SELECT COUNT(*) FROM products')->fetchColumn(),
    'categories' => (int) $db->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
    'gallery'    => (int) $db->query('SELECT COUNT(*) FROM gallery')->fetchColumn(),
    'faqs'       => (int) $db->query('SELECT COUNT(*) FROM faqs')->fetchColumn(),
    'outOfStock' => (int) $db->query("SELECT COUNT(*) FROM products WHERE stock_status = 'out_of_stock'")->fetchColumn(),
    'featured'   => (int) $db->query('SELECT COUNT(*) FROM products WHERE is_featured = 1')->fetchColumn(),
];

$pageTitle  = 'Dashboard';
$activeMenu = 'dashboard';
require __DIR__ . '/includes/header.php';
?>

<p class="admin-welcome">Welcome back, <strong><?= e(currentAdminName()) ?></strong> — here's what's happening at Vibe Baker.</p>

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-card__icon" style="background:#FCE4E9;color:#C9184A;"><i class="fa-solid fa-cake-candles"></i></div>
    <div><strong><?= $stats['products'] ?></strong><span>Total Products</span></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:#E4F2FC;color:#1E7DC9;"><i class="fa-solid fa-layer-group"></i></div>
    <div><strong><?= $stats['categories'] ?></strong><span>Categories</span></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:#FFF3E4;color:#C9A24B;"><i class="fa-solid fa-star"></i></div>
    <div><strong><?= $stats['featured'] ?></strong><span>Featured Products</span></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:#FDECEC;color:#D33;"><i class="fa-solid fa-triangle-exclamation"></i></div>
    <div><strong><?= $stats['outOfStock'] ?></strong><span>Out of Stock</span></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:#F0E8FC;color:#7A3EC9;"><i class="fa-solid fa-images"></i></div>
    <div><strong><?= $stats['gallery'] ?></strong><span>Gallery Images</span></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__icon" style="background:#E4FCEF;color:#1E9C5A;"><i class="fa-solid fa-circle-question"></i></div>
    <div><strong><?= $stats['faqs'] ?></strong><span>FAQs</span></div>
  </div>
</div>

<div class="quick-links">
  <h2>Quick Actions</h2>
  <div class="quick-links__grid">
    <a href="products.php?action=add" class="quick-link"><i class="fa-solid fa-plus"></i> Add Product</a>
    <a href="categories.php?action=add" class="quick-link"><i class="fa-solid fa-plus"></i> Add Category</a>
    <a href="gallery.php?action=add" class="quick-link"><i class="fa-solid fa-plus"></i> Upload Gallery Image</a>
    <a href="contact.php" class="quick-link"><i class="fa-brands fa-whatsapp"></i> Update WhatsApp Number</a>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
