<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'Admin';
$adminNav = $adminNav ?? '';
$adminNavFile = basename($_SERVER['PHP_SELF'] ?? '');
if ($adminNav === '' && $adminNavFile !== '') {
    if ($adminNavFile === 'index.php') {
        $adminNav = 'dashboard';
    } elseif ($adminNavFile === 'coaches.php' || $adminNavFile === 'coach_edit.php') {
        $adminNav = 'coaches';
    } elseif ($adminNavFile === 'users.php') {
        $adminNav = 'users';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?> — Admin — Fitness Frontier</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
  <header class="site-header admin-header">
    <div class="admin-brand">
      <a href="index.php" class="logo">Fitness <span>Frontier</span></a>
      <span class="admin-badge">Admin</span>
    </div>
    <nav class="admin-nav" aria-label="Admin">
      <a href="index.php" class="admin-nav-link<?= $adminNav === 'dashboard' ? ' is-active' : '' ?>">Overview</a>
      <a href="users.php" class="admin-nav-link<?= $adminNav === 'users' ? ' is-active' : '' ?>">Members</a>
      <a href="coaches.php" class="admin-nav-link<?= $adminNav === 'coaches' ? ' is-active' : '' ?>">Coaches</a>
      <a href="../index.php" class="admin-nav-link admin-nav-link--muted">View site</a>
      <a href="logout.php" class="admin-nav-link admin-nav-link--logout">Log out</a>
    </nav>
  </header>
