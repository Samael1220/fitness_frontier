<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

$coachId = isset($_SESSION['coaching_coach_id']) ? (int) $_SESSION['coaching_coach_id'] : 0;
if ($coachId < 1) {
    header('Location: choose_coach.php');
    exit;
}

$error = $_SESSION['coaching_error'] ?? '';
unset($_SESSION['coaching_error']);

$coachName = '';
try {
    $pdo = db();
    $uid = current_user_id();
    if ($uid !== null && user_blocked_from_new_coaching($pdo, $uid)) {
        unset($_SESSION['coaching_coach_id']);
        $_SESSION['coaching_error'] = 'You cannot start a new package while one is already active or pending.';
        header('Location: choose_coach.php');
        exit;
    }
    $cstmt = $pdo->prepare('SELECT full_name FROM coaches WHERE coach_id = ? LIMIT 1');
    $cstmt->execute([$coachId]);
    $crow = $cstmt->fetch();
    if (!$crow) {
        unset($_SESSION['coaching_coach_id']);
        header('Location: choose_coach.php');
        exit;
    }
    $coachName = (string) $crow['full_name'];

    $pst = $pdo->prepare(
        'SELECT package_id, name, session_count, price_php FROM coach_packages
         WHERE coach_id = ? ORDER BY sort_order ASC, package_id ASC'
    );
    $pst->execute([$coachId]);
    $packages = $pst->fetchAll();
} catch (Throwable $e) {
    $packages = [];
}

$pageTitle = 'Choose coaching package';
require_once __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/styleChooseCoaching.css">

<main class="coaching-layout">
  <div class="coaching-header">
    <h1 class="section-title coaching-title">Session package</h1>
    <hr class="coaching-divider">
    <p class="coaching-subtitle">
      Coach: <strong><?= h($coachName) ?></strong>
      <a href="choose_coach.php" class="coaching-change-link">Change coach</a>
    </p>
  </div>

  <?php if ($error !== ''): ?>
    <div class="alert alert-error"><?= h($error) ?></div>
  <?php endif; ?>

  <?php if ($packages === []): ?>
    <div class="alert alert-error">This coach has no session packages yet. Ask an admin to add packs (up to three per coach).</div>
  <?php else: ?>
    <form method="post" action="process_choose_coaching.php">
      <div class="package-list">
        <?php foreach ($packages as $pkg): ?>
          <label class="package-card">
            <span class="package-card-accent"></span>
            <div class="package-radio-wrap">
              <input type="radio" name="package_id" value="<?= (int) $pkg['package_id'] ?>" required class="package-radio">
            </div>
            <div class="package-info">
              <span class="package-name"><?= h($pkg['name']) ?></span>
              <span class="package-sessions">
                <?= (int) $pkg['session_count'] ?> sessions
                <span class="session-dot"></span>
                Includes priority support
              </span>
            </div>
            <div class="package-price-wrap">
              <span class="package-price">
                <span class="package-currency">₱</span><?= number_format((float) $pkg['price_php'], 0) ?>
              </span>
            </div>
          </label>
        <?php endforeach; ?>
      </div>
      <button type="submit" class="btn btn-primary coaching-submit-btn">Continue to payment</button>
    </form>
  <?php endif; ?>

  <p class="coaching-hint"><a href="dashboard.php">Back to dashboard</a></p>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
