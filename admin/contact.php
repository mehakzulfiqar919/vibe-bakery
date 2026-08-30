<?php
/**
 * ============================================================
 * CONTACT INFORMATION MANAGEMENT
 * ============================================================
 * Controls WhatsApp number, phone, email, address, map link,
 * business hours, and social links. The WhatsApp number here
 * is the SAME number used by the public checkout to send orders.
 */

require_once __DIR__ . '/includes/bootstrap.php';
requireAdminLogin();

$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $whatsapp = preg_replace('/[^0-9]/', '', $_POST['whatsapp_number'] ?? ''); // digits only

    if ($whatsapp === '' || strlen($whatsapp) < 10) {
        $formError = 'Please enter a valid WhatsApp number including country code (digits only, e.g. 923001234567).';
    } else {
        $googleMapsRaw = trim($_POST['google_maps_link'] ?? '');
        // Smart handling: if the person pasted the FULL <iframe src="..."> embed code
        // instead of just the URL, automatically extract the URL from inside src="...".
        if (preg_match('/src=["\']([^"\']+)["\']/i', $googleMapsRaw, $matches)) {
            $googleMapsRaw = $matches[1];
        }

        $mapsLinkValid = $googleMapsRaw === '' || filter_var($googleMapsRaw, FILTER_VALIDATE_URL);

        if (!$mapsLinkValid) {
            $formError = 'The Google Maps link doesn\'t look valid. Paste the full embed URL (starts with https://www.google.com/maps/embed?...) — see the hint below the field.';
        } else {
            $data = [
                'whatsapp_number'  => $whatsapp,
                'phone_number'     => cleanInput($_POST['phone_number'] ?? ''),
                'email'            => cleanInput($_POST['email'] ?? ''),
                'address'          => cleanInput($_POST['address'] ?? ''),
                'google_maps_link' => $googleMapsRaw,
                'business_hours'   => cleanInput($_POST['business_hours'] ?? ''),
                'facebook_url'     => cleanInput($_POST['facebook_url'] ?? ''),
                'instagram_url'    => cleanInput($_POST['instagram_url'] ?? ''),
                'tiktok_url'       => cleanInput($_POST['tiktok_url'] ?? ''),
            ];
            $settingsModel->setMany($data);
            setFlash('success', 'Contact information updated.');
            header('Location: contact.php');
            exit;
        }
    }
}

$settings = $settingsModel->getAll();

$pageTitle  = 'Contact Information';
$activeMenu = 'contact';
require __DIR__ . '/includes/header.php';
?>

<?= renderFlash() ?>

<div class="panel">
  <?php if ($formError): ?><div class="alert alert--error"><?= e($formError) ?></div><?php endif; ?>

  <form method="POST" action="contact.php" class="admin-form">
    <?= csrfField() ?>

    <div class="form-group">
      <label><i class="fa-brands fa-whatsapp"></i> WhatsApp Number *</label>
      <input type="text" name="whatsapp_number" required value="<?= e($settings['whatsapp_number'] ?? '') ?>" placeholder="923001234567">
      <small>Country code + number, digits only, no spaces or +. This is where ALL customer orders are sent.</small>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Phone Number</label>
        <input type="text" name="phone_number" value="<?= e($settings['phone_number'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?= e($settings['email'] ?? '') ?>">
      </div>
    </div>

    <div class="form-group">
      <label>Address</label>
      <textarea name="address" rows="2"><?= e($settings['address'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
      <label>Google Maps Embed / Share Link</label>
      <input type="text" name="google_maps_link" value="<?= e($settings['google_maps_link'] ?? '') ?>" placeholder="https://www.google.com/maps/embed?pb=...">
      <small>Go to Google Maps → Share → "Embed a map" tab. You can paste either just the URL, or the full &lt;iframe&gt; code — we'll extract the link automatically either way.</small>
    </div>

    <div class="form-group">
      <label>Business Hours</label>
      <input type="text" name="business_hours" value="<?= e($settings['business_hours'] ?? '') ?>">
    </div>

    <div class="form-row form-row--3">
      <div class="form-group">
        <label><i class="fa-brands fa-facebook"></i> Facebook URL</label>
        <input type="text" name="facebook_url" value="<?= e($settings['facebook_url'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label><i class="fa-brands fa-instagram"></i> Instagram URL</label>
        <input type="text" name="instagram_url" value="<?= e($settings['instagram_url'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label><i class="fa-brands fa-tiktok"></i> TikTok URL</label>
        <input type="text" name="tiktok_url" value="<?= e($settings['tiktok_url'] ?? '') ?>">
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn--primary">Save Changes</button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
