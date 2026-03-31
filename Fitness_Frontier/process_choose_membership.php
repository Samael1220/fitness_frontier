<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: choose_membership.php');
    exit;
}

$planId = (int) ($_POST['plan_id'] ?? 0);
$userId = current_user_id();
if ($userId === null || $planId < 1) {
    $_SESSION['membership_error'] = 'Invalid selection.';
    header('Location: choose_membership.php');
    exit;
}

try {
    $pdo = db();
    $stmt = $pdo->prepare(
        'SELECT plan_id, price_php, duration_months FROM membership_plans WHERE plan_id = ? LIMIT 1'
    );
    $stmt->execute([$planId]);
    $plan = $stmt->fetch();
} catch (Throwable $e) {
    $_SESSION['membership_error'] = 'Database error.';
    header('Location: choose_membership.php');
    exit;
}

if (!$plan) {
    $_SESSION['membership_error'] = 'Plan not found.';
    header('Location: choose_membership.php');
    exit;
}

try {
    $ins = $pdo->prepare(
        'INSERT INTO user_memberships (user_id, plan_id, amount_paid, status)
         VALUES (?, ?, ?, \'pending_payment\')'
    );
    $ins->execute([$userId, $planId, $plan['price_php']]);
    $_SESSION['pending_membership_id'] = (int) $pdo->lastInsertId();
} catch (Throwable $e) {
    $_SESSION['membership_error'] = 'Could not start checkout.';
    header('Location: choose_membership.php');
    exit;
}

header('Location: payment.php');
exit;
