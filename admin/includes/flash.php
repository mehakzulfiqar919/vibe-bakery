<?php
/**
 * ============================================================
 * FLASH MESSAGES
 * ============================================================
 * Simple one-time session-based success/error banners shown
 * after redirect-on-POST (Post/Redirect/Get pattern).
 */

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function renderFlash(): string
{
    if (empty($_SESSION['flash'])) return '';

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    $icon = $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
    return '<div class="alert alert--' . e($flash['type']) . '"><i class="fa-solid ' . $icon . '"></i> ' . e($flash['message']) . '</div>';
}
