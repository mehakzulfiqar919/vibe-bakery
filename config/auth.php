<?php
/**
 * ============================================================
 * AUTH MIDDLEWARE
 * ============================================================
 * Include this at the top of every protected admin page.
 * Redirects to the login page if no valid admin session exists.
 */

require_once __DIR__ . '/security.php';
secureSessionStart();

function requireAdminLogin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: /admin/login.php');
        exit;
    }
}

function currentAdminName(): string
{
    return $_SESSION['admin_name'] ?? 'Admin';
}
