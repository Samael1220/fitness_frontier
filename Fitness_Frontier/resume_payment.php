<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

$userId = current_user_id();
if ($userId === null) {
    header('Location: login.php');
    exit;
}

try {
    $pdo = db();
    $stmt = $pdo->prepare(
        "SELECT membership_id FROM user_memberships
         WHERE user_id = ? AND status = 'pending_payment'
         ORDER BY created_at DESC LIMIT 1"
    );
    $stmt->execute([$userId]);
    $row = $stmt->fetch();
} catch (Throwable $e) {
    $row = false;
}

if (!$row) {
    header('Location: dashboard.php');
    exit;
}

$_SESSION['pending_membership_id'] = (int) $row['membership_id'];
header('Location: payment.php');
exit;
