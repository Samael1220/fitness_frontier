<?php
declare(strict_types=1);
$pageTitle   = $pageTitle   ?? 'Fitness Frontier';
$pageDesc    = $pageDesc    ?? 'A modern gym built for strength, conditioning, and community. Memberships and personal coaching in one place.';
$canonicalBase = 'http://localhost/Fitness_Frontier';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?> — Fitness Frontier</title>
  <meta name="description" content="<?= h($pageDesc) ?>">
  <meta name="theme-color" content="#f95d00">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header" id="site-header">
    <a href="index.php" class="logo" aria-label="Fitness Frontier — Home">
      <img src="pictures/logo (1).png" alt="" class="logo-img" width="40" height="40">
      <span class="logo-text">Fitness <span>Frontier</span></span>
    </a>

    <!-- Hamburger (mobile only) -->
    <button class="nav-toggle" id="nav-toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="nav-menu">
      <span></span><span></span><span></span>
    </button>

    <nav class="nav-actions" id="nav-menu" aria-label="Main navigation">
      <a href="about.php" class="nav-link" id="nav-about">About</a>
      <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="dashboard.php" class="nav-link" id="nav-dashboard">Dashboard</a>
        <a href="logout.php" class="nav-link" id="nav-logout">Log out</a>
      <?php else: ?>
        <a href="login.php" class="nav-link" id="nav-login">Login</a>
        <a href="register.php" class="btn btn-primary" id="nav-register">Join Now</a>
      <?php endif; ?>
    </nav>
  </header>

  <script>
    /* Header scroll shrink */
    (function () {
      const hdr = document.getElementById('site-header');
      const onScroll = () => hdr.classList.toggle('scrolled', window.scrollY > 40);
      window.addEventListener('scroll', onScroll, { passive: true });

      /* Mobile nav toggle */
      const btn = document.getElementById('nav-toggle');
      const menu = document.getElementById('nav-menu');
      btn.addEventListener('click', () => {
        const open = menu.classList.toggle('nav-open');
        btn.setAttribute('aria-expanded', open);
        btn.classList.toggle('is-open', open);
      });
    })();
  </script>
