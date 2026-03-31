<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

$pendingId = isset($_SESSION['pending_coaching_order_id']) ? (int) $_SESSION['pending_coaching_order_id'] : 0;
$userId = current_user_id();

if ($pendingId < 1 || $userId === null) {
    header('Location: choose_coach.php');
    exit;
}

try {
    $pdo = db();
    $stmt = $pdo->prepare(
        'SELECT o.order_id, o.amount_paid, o.status, p.name AS package_name, p.session_count,
                c.full_name AS coach_name
         FROM user_coaching_orders o
         JOIN coach_packages p ON p.package_id = o.package_id
         JOIN coaches c ON c.coach_id = o.coach_id
         WHERE o.order_id = ? AND o.user_id = ? LIMIT 1'
    );
    $stmt->execute([$pendingId, $userId]);
    $row = $stmt->fetch();
} catch (Throwable $e) {
    $row = false;
}

if (!$row || $row['status'] !== 'pending_payment') {
    unset($_SESSION['pending_coaching_order_id']);
    header('Location: dashboard.php');
    exit;
}

$error = $_SESSION['payment_coaching_error'] ?? '';
unset($_SESSION['payment_coaching_error']);

$pageTitle = 'Coaching payment';
require_once __DIR__ . '/includes/header.php';
?>
<main class="page-narrow" style="max-width: 480px;">
  <h1 class="section-title" style="margin-top: 0;">Mock card payment</h1>
  <p style="color: var(--muted); margin-top: -0.5rem;">
    Local demo only — no real charges.<br>
    Coach: <strong><?= h($row['coach_name']) ?></strong><br>
    Package: <strong><?= h($row['package_name']) ?></strong>
    (<?= (int) $row['session_count'] ?> sessions) ·
    <strong style="color: var(--orange);">₱<?= number_format((float) $row['amount_paid'], 0) ?></strong>
  </p>
  <?php if ($error !== ''): ?>
    <div class="alert alert-error"><?= h($error) ?></div>
  <?php endif; ?>
  <div class="form-card">
    <form method="post" action="process_payment_coaching.php">
      <div class="form-group">
        <label for="card_name">Name on card</label>
        <input type="text" id="card_name" name="card_name" required maxlength="120" placeholder="Any name">
      </div>
      <div class="form-group">
        <label for="card_number">Card number (mock)</label>
        <input type="text" id="card_number" name="card_number" required maxlength="19"
               placeholder="16 digits" pattern="[0-9\s]{13,19}" inputmode="numeric">
      </div>
      <div class="form-group">
        <label for="expiry">Expiry (MM/YY)</label>
        <input type="text" id="expiry" name="expiry" required maxlength="5" placeholder="12/28">
      </div>
      <div class="form-group">
        <label for="cvv">CVV</label>
        <input type="text" id="cvv" name="cvv" required maxlength="4" pattern="[0-9]{3,4}" inputmode="numeric">
      </div>
      <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">Pay ₱<?= number_format((float) $row['amount_paid'], 0) ?></button>
    </form>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
