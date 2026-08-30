<?php
/**
 * ============================================================
 * ADMIN BOOTSTRAP
 * ============================================================
 * Included at the top of every protected admin page. Loads DB,
 * security helpers, auth middleware, and all models in one line:
 *
 *   require_once __DIR__ . '/../includes/bootstrap.php';
 *   requireAdminLogin();
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/flash.php';

require_once __DIR__ . '/../models/AdminModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/GalleryModel.php';
require_once __DIR__ . '/../models/FaqModel.php';
require_once __DIR__ . '/../models/SettingsModel.php';

$db = getDB();

$adminModel    = new AdminModel($db);
$categoryModel = new CategoryModel($db);
$productModel  = new ProductModel($db);
$galleryModel  = new GalleryModel($db);
$faqModel      = new FaqModel($db);
$settingsModel = new SettingsModel($db);
