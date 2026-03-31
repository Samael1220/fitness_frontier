<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

$error = $_SESSION['membership_error'] ?? '';
unset($_SESSION['membership_error']);

try {
    $pdo = db();
    $plans = $pdo->query(
        'SELECT plan_id, name, duration_months, price_php FROM membership_plans ORDER BY duration_months ASC'
    )->fetchAll();
} catch (Throwable $e) {
    $plans = [];
}

$pageTitle = 'Choose membership';
require_once __DIR__ . '/includes/header.php';
?>
<main class="page-narrow" style="max-width: 520px;">
  <h1 class="section-title" style="margin-top: 0;">Select your plan</h1>
  <?php if ($error !== ''): ?>
    <div class="alert alert-error"><?= h($error) ?></div>
  <?php endif; ?>
  <?php if ($plans === []): ?>
    <div class="alert alert-error">No plans found. Import <code>sql/fitness_frontier.sql</code> into MySQL.</div>
  <?php else: ?>
    <div class="form-card">
      <form method="post" action="process_choose_membership.php">
        <?php foreach ($plans as $p): ?>
          <label class="card" style="display: block; cursor: pointer; margin-bottom: 0.75rem;">
            <input type="radio" name="plan_id" value="<?= (int) $p['plan_id'] ?>" required
                   style="margin-right: 0.5rem;">
            <strong><?= h($p['name']) ?></strong>
            — <?= (int) $p['duration_months'] ?> mo ·
            <span style="color: var(--orange); font-weight: 800;">₱<?= number_format((float) $p['price_php'], 0) ?></span>
          </label>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Continue to payment</button>
      </form>
    </div>
  <?php endif; ?>
  <p class="form-hint"><a href="dashboard.php">Back to dashboard</a></p>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
