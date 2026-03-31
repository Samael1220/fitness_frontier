<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

$error = $_SESSION['coach_pick_error'] ?? '';
unset($_SESSION['coach_pick_error']);

$coaches = [];
$coachingGateBlocked = false;
try {
    $pdo = db();
    $uid = current_user_id();
    if ($uid !== null) {
        $coachingGateBlocked = user_blocked_from_new_coaching($pdo, $uid);
    }
    $coaches = $pdo->query(
        'SELECT coach_id, full_name, image_file FROM coaches ORDER BY sort_order ASC, coach_id ASC'
    )->fetchAll();
} catch (Throwable $e) {
    $coaches = [];
}

$pageTitle = 'Choose your coach';
require_once __DIR__ . '/includes/header.php';
?>
<main style="max-width: 900px; margin: 0 auto;">
  <h1 class="section-title" style="margin-top: 0;">Avail a coach</h1>
  <p style="color: var(--muted); margin-top: -0.5rem;">
    Choose your trainer. Next you will pick a session package and complete mock card payment.
  </p>
  <?php if ($error !== ''): ?>
    <div class="alert alert-error"><?= h($error) ?></div>
  <?php endif; ?>
  <?php if ($coachingGateBlocked): ?>
    <div class="alert alert-error">
      You already have coaching sessions in progress or a pending coaching payment.
      Use sessions on your <a href="dashboard.php">dashboard</a>, or cancel, before booking another coach.
    </div>
  <?php endif; ?>
  <?php if ($coaches === []): ?>
    <div class="alert alert-error">
      No coaches in the database. Import <code>sql/fitness_frontier.sql</code> or run <code>sql/migrate_coaches_trainers.sql</code>.
    </div>
  <?php elseif (!$coachingGateBlocked): ?>
    <form method="post" action="process_choose_coach.php" class="coach-picker-form">
      <div class="coach-picker-grid">
        <?php foreach ($coaches as $c): ?>
          <label class="card coach-card-pick">
            <input type="radio" name="coach_id" value="<?= (int) $c['coach_id'] ?>" required class="coach-radio">
            <span class="coach-card-inner">
              <span class="coach-photo-wrap">
                <img src="pictures/<?= h($c['image_file']) ?>" alt="<?= h($c['full_name']) ?>" class="coach-photo" width="280" height="280" loading="lazy">
              </span>
              <strong class="coach-name"><?= h($c['full_name']) ?></strong>
            </span>
          </label>
        <?php endforeach; ?>
      </div>
      <button type="submit" class="btn btn-primary" style="width: 100%; max-width: 420px; margin: 1.25rem auto 0; display: block;">
        Continue to packages
      </button>
    </form>
  <?php endif; ?>
  <p class="form-hint"><a href="dashboard.php">Back to dashboard</a></p>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
