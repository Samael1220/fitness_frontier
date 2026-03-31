<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

/**
 * User cannot start a new coach checkout while a package is active (sessions left)
 * or a coaching payment is still pending.
 */
function user_blocked_from_new_coaching(PDO $pdo, int $userId): bool
{
    $p = $pdo->prepare(
        "SELECT COUNT(*) FROM user_coaching_orders
         WHERE user_id = ?
           AND (
             status = 'pending_payment'
             OR (status = 'completed' AND COALESCE(sessions_remaining, 0) > 0)
           )"
    );
    $p->execute([$userId]);

    return (int) $p->fetchColumn() > 0;
}

/** Max session packages each coach may have (admin). */
const MAX_COACH_PACKAGES_PER_COACH = 3;

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

function current_admin_id(): ?int
{
    return isset($_SESSION['admin_id']) ? (int) $_SESSION['admin_id'] : null;
}

/** Project-root `pictures/` directory for coach photos. */
function coach_pictures_dir(): string
{
    return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'pictures';
}

/**
 * Move uploaded coach image from $_FILES['coach_image'] (or custom key).
 * Returns stored basename or null if no file / invalid / failed.
 *
 * @param array<string, mixed>|null $file One element of $_FILES
 */
function process_coach_image_upload(?array $file): ?string
{
    if ($file === null) {
        return null;
    }
    $err = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($err === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($err !== UPLOAD_ERR_OK) {
        return null;
    }
    $tmp = $file['tmp_name'] ?? '';
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        return null;
    }
    $maxBytes = 2 * 1024 * 1024;
    $size = (int) ($file['size'] ?? 0);
    if ($size < 1 || $size > $maxBytes) {
        return null;
    }
    if (!extension_loaded('fileinfo')) {
        return null;
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp);
    $map = [
        'image/jpeg' => '.jpg',
        'image/png' => '.png',
        'image/gif' => '.gif',
        'image/webp' => '.webp',
    ];
    if (!isset($map[$mime])) {
        return null;
    }
    $ext = $map[$mime];
    $base = 'coach_' . bin2hex(random_bytes(8)) . $ext;
    $dir = coach_pictures_dir();
    if (!is_dir($dir) || !is_writable($dir)) {
        return null;
    }
    $dest = $dir . DIRECTORY_SEPARATOR . $base;
    if (!move_uploaded_file($tmp, $dest)) {
        return null;
    }

    return $base;
}

/** Remove a previously stored coach upload (only safe basenames). */
function delete_coach_uploaded_file(?string $filename): void
{
    if ($filename === null || $filename === '') {
        return;
    }
    if (!preg_match('/^coach_[a-f0-9]{16}\.(jpg|png|gif|webp)$/i', $filename)) {
        return;
    }
    $path = coach_pictures_dir() . DIRECTORY_SEPARATOR . $filename;
    if (is_file($path)) {
        @unlink($path);
    }
}

/** Safe filename for pictures/trainer photos. */
function sanitize_coach_image_filename(string $name): ?string
{
    $name = trim($name);
    if ($name === '' || strlen($name) > 120) {
        return null;
    }
    if (!preg_match('/^[a-zA-Z0-9._-]+$/', $name)) {
        return null;
    }
    $lower = strtolower($name);
    foreach (['.jpg', '.jpeg', '.png', '.gif', '.webp'] as $ext) {
        if (str_ends_with($lower, $ext)) {
            return $name;
        }
    }

    return null;
}
