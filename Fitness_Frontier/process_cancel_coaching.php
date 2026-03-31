<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$userId = current_user_id();
$orderId = (int) ($_POST['order_id'] ?? 0);
if ($userId === null || $orderId < 1) {
    header('Location: dashboard.php');
    exit;
}

try {
    $pdo = db();
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'SELECT o.order_id, o.status, o.sessions_remaining, o.paid_at, p.session_count AS package_sessions
         FROM user_coaching_orders o
         INNER JOIN coach_packages p ON p.package_id = o.package_id
         WHERE o.order_id = ? AND o.user_id = ?
         FOR UPDATE'
    );
    $stmt->execute([$orderId, $userId]);
    $ord = $stmt->fetch();

    if (!$ord) {
        $pdo->rollBack();
        $_SESSION['flash_err'] = 'Order not found.';
        header('Location: dashboard.php');
        exit;
    }

    $status = (string) $ord['status'];
    if ($status === 'cancelled') {
        $pdo->rollBack();
        header('Location: dashboard.php');
        exit;
    }

    $today = new DateTimeImmutable('today');
    $daysUsed = 0;
    $sessionsUsed = 0;

    if ($status === 'pending_payment') {
        $sessionsUsed = 0;
        $daysUsed = 0;
    } elseif ($status === 'completed') {
        $remaining = (int) ($ord['sessions_remaining'] ?? 0);
        $pkgTotal = (int) $ord['package_sessions'];
        if ($remaining < 1) {
            $pdo->rollBack();
            $_SESSION['flash_err'] = 'This package has no sessions left to cancel.';
            header('Location: dashboard.php');
            exit;
        }
        $sessionsUsed = max(0, $pkgTotal - $remaining);
        if (!empty($ord['paid_at'])) {
            $paidDay = new DateTimeImmutable(substr((string) $ord['paid_at'], 0, 10));
            $daysUsed = (int) $paidDay->diff($today)->days + 1;
            if ($daysUsed < 0) {
                $daysUsed = 0;
            }
        }
        if ($daysUsed > 65535) {
            $daysUsed = 65535;
        }
    } else {
        $pdo->rollBack();
        $_SESSION['flash_err'] = 'This order cannot be cancelled.';
        header('Location: dashboard.php');
        exit;
    }

    $upd = $pdo->prepare(
        'UPDATE user_coaching_orders SET status = \'cancelled\', cancelled_at = NOW(),
             sessions_remaining = 0, sessions_used_at_cancel = ?, days_used_at_cancel = ?
         WHERE order_id = ? AND user_id = ?'
    );
    $upd->execute([$sessionsUsed, $daysUsed, $orderId, $userId]);

    if ((int) ($_SESSION['pending_coaching_order_id'] ?? 0) === $orderId) {
        unset($_SESSION['pending_coaching_order_id'], $_SESSION['coaching_coach_id']);
    }

    $pdo->commit();
    $_SESSION['flash_ok'] = 'Coaching cancelled. Details are saved in your history.';
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['flash_err'] = 'Could not cancel coaching. If the database was not migrated, run sql/migrate_cancel_and_sessions.sql.';
    header('Location: dashboard.php');
    exit;
}

header('Location: dashboard.php');
exit;
