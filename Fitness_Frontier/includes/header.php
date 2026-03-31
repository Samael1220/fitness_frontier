<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'Fitness Frontier';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?> — Fitness Frontier</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <a href="index.php" class="logo">Fitness <span>Frontier</span></a>
    <nav class="nav-actions">
      <a href="admin/login.php" class="btn btn-ghost">Admin</a>
      <a href="about.php" class="btn btn-ghost">About</a>
      <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="dashboard.php" class="btn btn-ghost">Dashboard</a>
        <a href="logout.php" class="btn btn-ghost">Log out</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-ghost">Login</a>
        <a href="register.php" class="btn btn-primary">Avail membership</a>
      <?php endif; ?>
    </nav>
  </header>
