<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: payment_coaching.php');
    exit;
}

$pendingId = isset($_SESSION['pending_coaching_order_id']) ? (int) $_SESSION['pending_coaching_order_id'] : 0;
$userId = current_user_id();

if ($pendingId < 1 || $userId === null) {
    header('Location: choose_coach.php');
    exit;
}

$cardNumber = preg_replace('/\D/', '', (string) ($_POST['card_number'] ?? ''));
$cvv = preg_replace('/\D/', '', (string) ($_POST['cvv'] ?? ''));

if (strlen($cardNumber) < 13 || strlen($cvv) < 3) {
    $_SESSION['payment_coaching_error'] = 'Enter a mock card number (13+ digits) and CVV.';
    header('Location: payment_coaching.php');
    exit;
}

$last4 = substr($cardNumber, -4);
$coachName = '';

try {
    $pdo = db();
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'SELECT o.order_id, o.status, c.full_name AS coach_name
         FROM user_coaching_orders o
         JOIN coaches c ON c.coach_id = o.coach_id
         WHERE o.order_id = ? AND o.user_id = ? LIMIT 1 FOR UPDATE'
    );
    $stmt->execute([$pendingId, $userId]);
    $ord = $stmt->fetch();

    if (!$ord || $ord['status'] !== 'pending_payment') {
        $pdo->rollBack();
        unset($_SESSION['pending_coaching_order_id']);
        header('Location: dashboard.php');
        exit;
    }

    $coachName = (string) $ord['coach_name'];

    $upd = $pdo->prepare(
        'UPDATE user_coaching_orders o
         INNER JOIN coach_packages p ON p.package_id = o.package_id
         SET o.status = \'completed\',
             o.card_last_four = ?,
             o.paid_at = NOW(),
             o.sessions_remaining = p.session_count
         WHERE o.order_id = ? AND o.user_id = ?'
    );
    $upd->execute([$last4, $pendingId, $userId]);

    $pdo->commit();
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['payment_coaching_error'] = 'Payment could not be recorded.';
    header('Location: payment_coaching.php');
    exit;
}

unset($_SESSION['pending_coaching_order_id'], $_SESSION['coaching_coach_id']);
$_SESSION['flash_ok'] = 'Coaching confirmed with ' . $coachName . '. Sessions are ready to use.';
header('Location: dashboard.php');
exit;
