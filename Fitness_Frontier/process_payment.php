<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: payment.php');
    exit;
}

$pendingId = isset($_SESSION['pending_membership_id']) ? (int) $_SESSION['pending_membership_id'] : 0;
$userId = current_user_id();

if ($pendingId < 1 || $userId === null) {
    header('Location: choose_membership.php');
    exit;
}

$cardNumber = preg_replace('/\D/', '', (string) ($_POST['card_number'] ?? ''));
$cvv = preg_replace('/\D/', '', (string) ($_POST['cvv'] ?? ''));

if (strlen($cardNumber) < 13 || strlen($cvv) < 3) {
    $_SESSION['payment_error'] = 'Enter a mock card number (13+ digits) and CVV.';
    header('Location: payment.php');
    exit;
}

$last4 = substr($cardNumber, -4);

try {
    $pdo = db();
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'SELECT membership_id, status FROM user_memberships
         WHERE membership_id = ? AND user_id = ? LIMIT 1 FOR UPDATE'
    );
    $stmt->execute([$pendingId, $userId]);
    $um = $stmt->fetch();

    if (!$um || $um['status'] !== 'pending_payment') {
        $pdo->rollBack();
        unset($_SESSION['pending_membership_id']);
        header('Location: dashboard.php');
        exit;
    }

    $stmt = $pdo->prepare(
        'SELECT duration_months FROM user_memberships um
         JOIN membership_plans mp ON mp.plan_id = um.plan_id
         WHERE um.membership_id = ? LIMIT 1'
    );
    $stmt->execute([$pendingId]);
    $dur = (int) ($stmt->fetch()['duration_months'] ?? 0);
    if ($dur < 1) {
        $pdo->rollBack();
        $_SESSION['payment_error'] = 'Invalid plan.';
        header('Location: payment.php');
        exit;
    }

    $upd = $pdo->prepare(
        'UPDATE user_memberships SET
            status = \'active\',
            start_date = CURDATE(),
            end_date = DATE_ADD(CURDATE(), INTERVAL ? MONTH),
            card_last_four = ?,
            paid_at = NOW()
         WHERE membership_id = ? AND user_id = ?'
    );
    $upd->execute([$dur, $last4, $pendingId, $userId]);

    $pdo->commit();
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['payment_error'] = 'Payment could not be recorded.';
    header('Location: payment.php');
    exit;
}

unset($_SESSION['pending_membership_id']);
$_SESSION['flash_ok'] = 'Membership activated. Welcome to Fitness Frontier!';
header('Location: dashboard.php');
exit;
