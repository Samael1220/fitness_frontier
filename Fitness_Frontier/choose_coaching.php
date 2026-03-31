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
<main class="page-narrow" style="max-width: 520px;">
  <h1 class="section-title" style="margin-top: 0;">Session package</h1>
  <p style="color: var(--muted); margin-top: -0.5rem;">
    Coach: <strong style="color: var(--orange);"><?= h($coachName) ?></strong>
    · <a href="choose_coach.php">Change coach</a>
  </p>
  <?php if ($error !== ''): ?>
    <div class="alert alert-error"><?= h($error) ?></div>
  <?php endif; ?>
  <?php if ($packages === []): ?>
    <div class="alert alert-error">This coach has no session packages yet. Ask an admin to add packs (up to three per coach).</div>
  <?php else: ?>
    <div class="form-card">
      <form method="post" action="process_choose_coaching.php">
        <?php foreach ($packages as $pkg): ?>
          <label class="card" style="display: block; cursor: pointer; margin-bottom: 0.75rem;">
            <input type="radio" name="package_id" value="<?= (int) $pkg['package_id'] ?>" required
                   style="margin-right: 0.5rem;">
            <strong><?= h($pkg['name']) ?></strong>
            — <?= (int) $pkg['session_count'] ?> sessions ·
            <span style="color: var(--orange); font-weight: 800;">₱<?= number_format((float) $pkg['price_php'], 0) ?></span>
          </label>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Continue to payment</button>
      </form>
    </div>
  <?php endif; ?>
  <p class="form-hint"><a href="dashboard.php">Back to dashboard</a></p>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
