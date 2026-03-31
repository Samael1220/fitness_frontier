<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: users.php');
    exit;
}

$orderId = (int) ($_POST['order_id'] ?? 0);
if ($orderId < 1) {
    $_SESSION['admin_flash_error'] = 'Invalid order.';
    header('Location: users.php');
    exit;
}

try {
    $pdo = db();
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT order_id, sessions_remaining FROM user_coaching_orders
         WHERE order_id = ? AND status = 'completed'
           AND COALESCE(sessions_remaining, 0) > 0
         FOR UPDATE"
    );
    $stmt->execute([$orderId]);
    $ord = $stmt->fetch();

    if (!$ord) {
        $pdo->rollBack();
        $_SESSION['admin_flash_error'] = 'No active sessions left to deduct for that order.';
        header('Location: users.php');
        exit;
    }

    $left = (int) $ord['sessions_remaining'] - 1;
    $upd = $pdo->prepare('UPDATE user_coaching_orders SET sessions_remaining = ? WHERE order_id = ?');
    $upd->execute([max(0, $left), $orderId]);

    $pdo->commit();
    $_SESSION['admin_flash_ok'] = $left < 1
        ? 'Session deducted. Member has used all sessions for this package.'
        : 'Session deducted. ' . $left . ' session' . ($left === 1 ? '' : 's') . ' remaining.';
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['admin_flash_error'] = 'Could not deduct session.';
    header('Location: users.php');
    exit;
}

header('Location: users.php');
exit;
