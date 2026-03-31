<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: choose_coaching.php');
    exit;
}

$coachId = isset($_SESSION['coaching_coach_id']) ? (int) $_SESSION['coaching_coach_id'] : 0;
$packageId = (int) ($_POST['package_id'] ?? 0);
$userId = current_user_id();

if ($userId === null || $packageId < 1 || $coachId < 1) {
    $_SESSION['coaching_error'] = 'Invalid selection.';
    header('Location: choose_coach.php');
    exit;
}

try {
    $pdo = db();
    if (user_blocked_from_new_coaching($pdo, $userId)) {
        unset($_SESSION['coaching_coach_id']);
        $_SESSION['coaching_error'] = 'Finish or cancel your current coaching before starting another.';
        header('Location: choose_coach.php');
        exit;
    }
    $chk = $pdo->prepare('SELECT coach_id FROM coaches WHERE coach_id = ? LIMIT 1');
    $chk->execute([$coachId]);
    if (!$chk->fetch()) {
        unset($_SESSION['coaching_coach_id']);
        $_SESSION['coaching_error'] = 'Invalid coach.';
        header('Location: choose_coach.php');
        exit;
    }

    $stmt = $pdo->prepare(
        'SELECT package_id, price_php, coach_id FROM coach_packages WHERE package_id = ? AND coach_id = ? LIMIT 1'
    );
    $stmt->execute([$packageId, $coachId]);
    $pkg = $stmt->fetch();
} catch (Throwable $e) {
    $_SESSION['coaching_error'] = 'Database error.';
    header('Location: choose_coaching.php');
    exit;
}

if (!$pkg) {
    $_SESSION['coaching_error'] = 'That package is not available for this coach.';
    header('Location: choose_coaching.php');
    exit;
}

try {
    $ins = $pdo->prepare(
        'INSERT INTO user_coaching_orders (user_id, coach_id, package_id, amount_paid, status, sessions_remaining)
         VALUES (?, ?, ?, ?, \'pending_payment\', NULL)'
    );
    $ins->execute([$userId, $coachId, $packageId, $pkg['price_php']]);
    $_SESSION['pending_coaching_order_id'] = (int) $pdo->lastInsertId();
} catch (Throwable $e) {
    $_SESSION['coaching_error'] = 'Could not start checkout. Ensure the database has coach_packages (import sql/fitness_frontier.sql or sql/migrate_to_coach_packages.sql).';
    header('Location: choose_coaching.php');
    exit;
}

header('Location: payment_coaching.php');
exit;
