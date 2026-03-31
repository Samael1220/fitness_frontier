<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = $_SESSION['admin_login_error'] ?? '';
unset($_SESSION['admin_login_error']);

$pageTitle = 'Admin login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?> — Fitness Frontier</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="page-narrow" style="max-width: 420px; margin: 0 auto; padding-top: 3rem;">
  <h1 class="section-title" style="margin-top: 0;">Admin login</h1>
  <p style="color: var(--muted); font-size: 0.95rem;">Members, coaches, and session packages.</p>
  <?php if ($error !== ''): ?>
    <div class="alert alert-error"><?= h($error) ?></div>
  <?php endif; ?>
  <div class="form-card">
    <form method="post" action="process_login.php">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required maxlength="120" autocomplete="username"
               placeholder="admin@fitness.com">
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn btn-primary" style="width: 100%;">Sign in</button>
    </form>
  </div>
  <p class="form-hint"><a href="../index.php">Back to site</a></p>
</main>
</body>
</html>
