<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: choose_coach.php');
    exit;
}

$coachId = (int) ($_POST['coach_id'] ?? 0);
$userId = current_user_id();

if ($userId === null || $coachId < 1) {
    $_SESSION['coach_pick_error'] = 'Please select a coach.';
    header('Location: choose_coach.php');
    exit;
}

try {
    $pdo = db();
    if (user_blocked_from_new_coaching($pdo, $userId)) {
        $_SESSION['coach_pick_error'] = 'Finish or cancel your current coaching package before choosing another coach.';
        header('Location: choose_coach.php');
        exit;
    }
    $stmt = $pdo->prepare('SELECT coach_id FROM coaches WHERE coach_id = ? LIMIT 1');
    $stmt->execute([$coachId]);
    if (!$stmt->fetch()) {
        $_SESSION['coach_pick_error'] = 'Invalid coach.';
        header('Location: choose_coach.php');
        exit;
    }
} catch (Throwable $e) {
    $_SESSION['coach_pick_error'] = 'Database error.';
    header('Location: choose_coach.php');
    exit;
}

$_SESSION['coaching_coach_id'] = $coachId;
header('Location: choose_coaching.php');
exit;
