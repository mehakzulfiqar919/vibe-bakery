<?php
/**
 * ============================================================
 * SECURITY HELPERS
 * ============================================================
 * Shared functions used by both the admin panel and (where
 * relevant) the public site. Covers:
 *  - Secure session bootstrap
 *  - CSRF token generation + verification
 *  - Input sanitization / output escaping (XSS protection)
 *  - Image upload validation
 */

/**
 * Start a hardened PHP session.
 * Call this at the very top of every protected page, before
 * any HTML output.
 */
function secureSessionStart(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        // Harden session cookie params
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,       // JS cannot read the session cookie
            'samesite' => 'Lax',      // CSRF mitigation at the cookie level
        ]);
        session_start();
    }

    // Regenerate session ID periodically to reduce fixation risk
    if (!isset($_SESSION['_last_regen'])) {
        $_SESSION['_last_regen'] = time();
    } elseif (time() - $_SESSION['_last_regen'] > 900) { // every 15 minutes
        session_regenerate_id(true);
        $_SESSION['_last_regen'] = time();
    }
}

/**
 * Generate (or reuse) a CSRF token for the current session.
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Output a hidden CSRF input field, ready to drop into any <form>.
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Verify a submitted CSRF token matches the session's token.
 * Call at the top of every POST handler. Dies with 403 on mismatch.
 */
function verifyCsrf(): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $submitted)) {
        http_response_code(403);
        die('Invalid or expired form submission (CSRF check failed). Please go back and try again.');
    }
}

/**
 * Escape a string for safe HTML output (XSS protection).
 * Use this EVERY time you print user-supplied or DB-sourced
 * text into HTML.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Trim + strip tags from freeform text input before it touches
 * the database. Prepared statements already stop SQL injection;
 * this additionally stops stray HTML/script tags being stored.
 */
function cleanInput(?string $value): string
{
    return trim(strip_tags($value ?? ''));
}

/**
 * Validate and move an uploaded image file into $destDir.
 * Returns the new filename on success, or throws an Exception
 * with a user-friendly message on failure.
 *
 * @param array  $file     A single item from $_FILES, e.g. $_FILES['image']
 * @param string $destDir  Absolute path to the upload folder (must exist & be writable)
 * @param int    $maxBytes Maximum allowed file size (default 4MB)
 */
function handleImageUpload(array $file, string $destDir, int $maxBytes = 4 * 1024 * 1024): string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        throw new Exception('No file was uploaded.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload failed (error code ' . $file['error'] . ').');
    }
    if ($file['size'] > $maxBytes) {
        throw new Exception('Image is too large. Maximum size is ' . round($maxBytes / 1024 / 1024) . 'MB.');
    }

    // Verify it's really an image (not a renamed .php etc.) by reading actual image info
    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        throw new Exception('The uploaded file is not a valid image.');
    }

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    $mime = $imageInfo['mime'];
    if (!isset($allowedMimes[$mime])) {
        throw new Exception('Only JPG, PNG, WEBP, or GIF images are allowed.');
    }

    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }

    // Generate a safe, unique filename — never trust the original filename
    $ext      = $allowedMimes[$mime];
    $filename = bin2hex(random_bytes(12)) . '.' . $ext;
    $destPath = rtrim($destDir, '/') . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        throw new Exception('Failed to save the uploaded image.');
    }

    return $filename;
}

/**
 * Convenience: delete a previously uploaded file if it exists.
 * Used when replacing/removing an image.
 */
function deleteUploadedFile(string $dir, ?string $filename): void
{
    if (!$filename) return;
    $path = rtrim($dir, '/') . '/' . $filename;
    if (is_file($path)) {
        @unlink($path);
    }
}
