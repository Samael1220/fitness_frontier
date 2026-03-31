<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';
require_admin();

$coachCount = 0;
$packageCount = 0;
$memberCount = 0;
$activeMemberships = 0;
$completedCoaching = 0;

try {
    $pdo = db();
    $coachCount = (int) $pdo->query('SELECT COUNT(*) FROM coaches')->fetchColumn();
    $packageCount = (int) $pdo->query('SELECT COUNT(*) FROM coach_packages')->fetchColumn();
    $memberCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $activeMemberships = (int) $pdo->query(
        "SELECT COUNT(*) FROM user_memberships WHERE status = 'active'"
    )->fetchColumn();
    $completedCoaching = (int) $pdo->query(
        "SELECT COUNT(*) FROM user_coaching_orders WHERE status = 'completed'"
    )->fetchColumn();
} catch (Throwable $e) {
    // leave zeros
}

$flashOk = $_SESSION['admin_flash_ok'] ?? '';
$flashErr = $_SESSION['admin_flash_error'] ?? '';
unset($_SESSION['admin_flash_ok'], $_SESSION['admin_flash_error']);

$adminNav = 'dashboard';
$pageTitle = 'Admin dashboard';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<main class="admin-main">
  <header class="admin-page-head admin-page-head--split">
    <div>
      <h1 class="admin-page-title">Overview</h1>
      <p class="admin-page-lead">Signed in as <strong><?= h((string) ($_SESSION['admin_email'] ?? '')) ?></strong></p>
    </div>
  </header>

  <?php if ($flashOk !== ''): ?>
    <div class="alert alert-success"><?= h($flashOk) ?></div>
  <?php endif; ?>
  <?php if ($flashErr !== ''): ?>
    <div class="alert alert-error"><?= h($flashErr) ?></div>
  <?php endif; ?>

  <div class="admin-stats">
    <article class="admin-stat-card">
      <span class="admin-stat-value"><?= $memberCount ?></span>
      <span class="admin-stat-label">Registered members</span>
    </article>
    <article class="admin-stat-card">
      <span class="admin-stat-value"><?= $activeMemberships ?></span>
      <span class="admin-stat-label">Active memberships</span>
    </article>
    <article class="admin-stat-card">
      <span class="admin-stat-value"><?= $coachCount ?></span>
      <span class="admin-stat-label">Coaches</span>
    </article>
    <article class="admin-stat-card">
      <span class="admin-stat-value"><?= $packageCount ?></span>
      <span class="admin-stat-label">Session packages</span>
    </article>
    <article class="admin-stat-card">
      <span class="admin-stat-value"><?= $completedCoaching ?></span>
      <span class="admin-stat-label">Paid coaching orders</span>
    </article>
  </div>

  <section class="admin-panel">
    <div class="admin-panel-head">
      <h2 class="admin-panel-title">Quick actions</h2>
    </div>
    <div class="admin-quick-grid">
      <a href="users.php" class="admin-quick-card">
        <span class="admin-quick-title">Member directory</span>
        <span class="admin-quick-desc">Plans, coaches booked, sessions remaining</span>
      </a>
      <a href="coaches.php" class="admin-quick-card">
        <span class="admin-quick-title">Coach roster</span>
        <span class="admin-quick-desc">Photos, packages, and pricing</span>
      </a>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
