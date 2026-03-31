<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
?>
<main>
  <div class="home-admin-strip">
    <a href="admin/login.php" class="home-admin-link">Admin login</a>
  </div>
  <section class="hero">
    <h1>Push your limits at <span class="accent">Fitness Frontier</span></h1>
    <p class="lead">
      A modern gym built for strength, conditioning, and community. Floor space, free weights,
      cardio zones, and expert coaching—everything you need to level up.
    </p>
    <div class="nav-actions" style="justify-content: center;">
      <a href="about.php" class="btn btn-ghost">About</a>
      <a href="login.php" class="btn btn-primary">Login</a>
      <a href="register.php" class="btn btn-ghost">Avail membership</a>
    </div>
  </section>

  <h2 class="section-title">Membership</h2>
  <p style="color: var(--muted); margin-top: -0.5rem;">Flexible plans. All prices in Philippine peso.</p>
  <div class="grid-cards">
    <article class="card">
      <h3>3 months</h3>
      <p class="price">₱6,000</p>
      <p>Great for trying the gym and building a routine.</p>
    </article>
    <article class="card">
      <h3>6 months</h3>
      <p class="price">₱9,000</p>
      <p>Stay consistent with a mid-length commitment.</p>
    </article>
    <article class="card">
      <h3>12 months</h3>
      <p class="price">₱14,000</p>
      <p>Best value for dedicated members.</p>
    </article>
  </div>

  <h2 class="section-title">Coaching services</h2>
  <p style="color: var(--muted); margin-top: -0.5rem;">One-on-one sessions with our trainers.</p>
  <div class="grid-cards">
    <article class="card">
      <h3>6 sessions</h3>
      <p class="price">₱5,000</p>
      <p>Focused blocks to learn form and programming basics.</p>
    </article>
    <article class="card">
      <h3>11 sessions</h3>
      <p class="price">₱9,000</p>
      <p>Build habits and see measurable progress.</p>
    </article>
    <article class="card">
      <h3>18 sessions</h3>
      <p class="price">₱13,000</p>
      <p>Deep dive into goals with sustained coaching.</p>
    </article>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
