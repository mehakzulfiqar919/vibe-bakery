<?php
/**
 * ============================================================
 * ADMIN HEADER + SIDEBAR PARTIAL
 * ============================================================
 * Included at the top of every dashboard page after
 * requireAdminLogin(). Expects $pageTitle and $activeMenu
 * to be set by the including page.
 */
$pageTitle  = $pageTitle ?? 'Dashboard';
$activeMenu = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> — Vibe Baker Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div class="admin-layout">

  <!-- ============ SIDEBAR ============ -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar__brand">
      <span>🍰</span>
      <div>
        <strong>Vibe Baker</strong>
        <small>Admin Panel</small>
      </div>
    </div>

    <nav class="sidebar__nav">
      <a href="index.php" class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
        <i class="fa-solid fa-gauge"></i> Dashboard
      </a>
      <a href="products.php" class="<?= $activeMenu === 'products' ? 'active' : '' ?>">
        <i class="fa-solid fa-cake-candles"></i> Products
      </a>
      <a href="categories.php" class="<?= $activeMenu === 'categories' ? 'active' : '' ?>">
        <i class="fa-solid fa-layer-group"></i> Categories
      </a>
      <a href="gallery.php" class="<?= $activeMenu === 'gallery' ? 'active' : '' ?>">
        <i class="fa-solid fa-images"></i> Gallery
      </a>
      <a href="faqs.php" class="<?= $activeMenu === 'faqs' ? 'active' : '' ?>">
        <i class="fa-solid fa-circle-question"></i> FAQs
      </a>
      <a href="about.php" class="<?= $activeMenu === 'about' ? 'active' : '' ?>">
        <i class="fa-solid fa-book-open"></i> About Us
      </a>
      <a href="hero.php" class="<?= $activeMenu === 'hero' ? 'active' : '' ?>">
        <i class="fa-solid fa-image"></i> Hero Section
      </a>
      <a href="contact.php" class="<?= $activeMenu === 'contact' ? 'active' : '' ?>">
        <i class="fa-solid fa-address-card"></i> Contact Info
      </a>
      <a href="settings.php" class="<?= $activeMenu === 'settings' ? 'active' : '' ?>">
        <i class="fa-solid fa-gear"></i> Website Settings
      </a>
      <a href="change-password.php" class="<?= $activeMenu === 'change-password' ? 'active' : '' ?>">
        <i class="fa-solid fa-key"></i> Change Password
      </a>
    </nav>

    <a href="logout.php" class="sidebar__logout">
      <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
    </a>
  </aside>

  <div class="admin-overlay" id="adminOverlay"></div>

  <!-- ============ MAIN CONTENT ============ -->
  <main class="admin-main">
    <header class="admin-topbar">
      <button class="admin-topbar__hamburger" id="sidebarToggle" aria-label="Toggle menu">
        <i class="fa-solid fa-bars"></i>
      </button>
      <h1><?= e($pageTitle) ?></h1>
      <div class="admin-topbar__user">
        <i class="fa-solid fa-circle-user"></i>
        <span><?= e(currentAdminName()) ?></span>
      </div>
    </header>

    <div class="admin-content">
