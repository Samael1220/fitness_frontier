<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$userId = current_user_id();
if ($userId === null) {
    header('Location: login.php');
    exit;
}

try {
    $pdo = db();
    $pdo->beginTransaction();

    $exp = $pdo->prepare(
        "UPDATE user_memberships SET status = 'expired'
         WHERE user_id = ? AND status = 'active' AND end_date IS NOT NULL AND end_date < CURDATE()"
    );
    $exp->execute([$userId]);

    $stmt = $pdo->prepare(
        "SELECT membership_id, start_date, end_date, status
         FROM user_memberships
         WHERE user_id = ? AND status = 'active'
         ORDER BY membership_id DESC
         FOR UPDATE"
    );
    $stmt->execute([$userId]);
    $rows = $stmt->fetchAll();
    $today = new DateTimeImmutable('today');
    $target = null;
    foreach ($rows as $r) {
        if (empty($r['end_date'])) {
            continue;
        }
        $end = new DateTimeImmutable((string) $r['end_date']);
        if ($end >= $today) {
            $target = $r;
            break;
        }
    }

    if ($target === null) {
        $pdo->rollBack();
        $_SESSION['flash_err'] = 'No active membership to cancel.';
        header('Location: dashboard.php');
        exit;
    }

    $daysUsed = 0;
    if (!empty($target['start_date'])) {
        $start = new DateTimeImmutable((string) $target['start_date']);
        $daysUsed = (int) $start->diff($today)->days + 1;
        if ($daysUsed < 0) {
            $daysUsed = 0;
        }
        if ($daysUsed > 65535) {
            $daysUsed = 65535;
        }
    }

    $upd = $pdo->prepare(
        'UPDATE user_memberships SET status = \'cancelled\', cancelled_at = NOW(),
             days_used_at_cancel = ?, end_date = CURDATE()
         WHERE membership_id = ? AND user_id = ? AND status = \'active\''
    );
    $upd->execute([$daysUsed, (int) $target['membership_id'], $userId]);
    if ($upd->rowCount() < 1) {
        $pdo->rollBack();
        $_SESSION['flash_err'] = 'Could not cancel membership.';
        header('Location: dashboard.php');
        exit;
    }

    $pdo->commit();
    $_SESSION['flash_ok'] = 'Membership cancelled. It appears in your history with days used.';
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['flash_err'] = 'Could not cancel membership. If you just updated the database, run sql/migrate_cancel_and_sessions.sql.';
    header('Location: dashboard.php');
    exit;
}

header('Location: dashboard.php');
exit;
