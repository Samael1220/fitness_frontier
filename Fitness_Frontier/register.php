<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: choose_membership.php');
    exit;
}

$error = $_SESSION['register_error'] ?? '';
unset($_SESSION['register_error']);
$old = $_SESSION['register_old'] ?? [];
unset($_SESSION['register_old']);

$pageTitle = 'Avail membership';
require_once __DIR__ . '/includes/header.php';
?>
<main class="page-narrow" style="max-width: 480px;">
  <h1 class="section-title" style="margin-top: 0;">Create your account</h1>
  <p style="color: var(--muted); margin-top: -0.5rem;">Register to pick a membership and complete mock payment.</p>
  <?php if ($error !== ''): ?>
    <div class="alert alert-error"><?= h($error) ?></div>
  <?php endif; ?>
  <div class="form-card">
    <form method="post" action="process_register.php" autocomplete="on">
      <div class="form-group">
        <label for="full_name">Full name</label>
        <input type="text" id="full_name" name="full_name" required maxlength="120"
               value="<?= h($old['full_name'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required maxlength="120"
               value="<?= h($old['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required maxlength="50"
               value="<?= h($old['username'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required minlength="6">
      </div>
      <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">Continue — pick plan</button>
    </form>
    <p class="form-hint">Already a member? <a href="login.php">Log in</a></p>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
