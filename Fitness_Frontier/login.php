<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);

$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>
<main class="page-narrow">
  <h1 class="section-title" style="margin-top: 30px;">Login</h1>
  <?php if ($error !== ''): ?>
    <div class="alert alert-error" style="margin-top: 20px;"><?= h($error) ?></div>
  <?php endif; ?>
  <div class="form-card">
    <form method="post" action="process_login.php" autocomplete="on">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required maxlength="50" autofocus>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">Log in</button>
    </form>
    <p class="form-hint">
      No account? <a href="register.php">Avail a membership now!</a>
    </p>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
