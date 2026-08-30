<?php
/**
 * ============================================================
 * PUBLIC SITE BOOTSTRAP
 * ============================================================
 * Loaded at the top of index.php. Pulls all admin-managed
 * content from the database using prepared statements/models,
 * so the public site reflects whatever the bakery owner has
 * configured in the Admin Panel — no code edits required.
 *
 * NOTE: Customer orders are NEVER written here or anywhere else
 * in this file — orders are generated client-side in JS and
 * sent straight to WhatsApp (see assets/js/app.js).
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';

require_once __DIR__ . '/../admin/models/SettingsModel.php';
require_once __DIR__ . '/../admin/models/CategoryModel.php';
require_once __DIR__ . '/../admin/models/ProductModel.php';
require_once __DIR__ . '/../admin/models/GalleryModel.php';
require_once __DIR__ . '/../admin/models/FaqModel.php';

$db = getDB();

$settingsModel = new SettingsModel($db);
$categoryModel = new CategoryModel($db);
$productModel  = new ProductModel($db);
$galleryModel  = new GalleryModel($db);
$faqModel      = new FaqModel($db);

$settings   = $settingsModel->getAll();
$categories = $categoryModel->getAll();
$products   = $productModel->getAll();
$gallery    = $galleryModel->getAll();
$faqs       = $faqModel->getAll();

/**
 * Small helper: read a setting with a fallback default,
 * always HTML-escaped for safe output.
 */
function setting(array $settings, string $key, string $default = ''): string
{
    $value = $settings[$key] ?? $default;
    return e($value !== '' ? $value : $default);
}
