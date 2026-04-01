<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
$pageTitle = 'Home';
$pageDesc  = 'Fitness Frontier — a modern gym built for strength, conditioning, and community. Flexible memberships and expert personal coaching.';
require_once __DIR__ . '/includes/header.php';
?>

<main>

  <!-- Admin strip -->
  <div class="home-admin-strip">
    <a href="admin/login.php" class="home-admin-link" id="home-admin-link">Admin login</a>
  </div>

  <!-- ═══════════════════════════════════════ HERO ══ -->
  <section class="hero" id="hero" aria-label="Hero">

    <!-- Background grid lines -->
    <div class="hero-grid-lines" aria-hidden="true">
      <span></span><span></span><span></span><span></span>
    </div>

    <div class="hero-content">

      <!-- Left column: text -->
      <div class="hero-text">

        <p class="hero-eyebrow" id="hero-eyebrow">
          <span class="eyebrow-dot"></span>
          <span>Est. 2025</span>
          <span class="eyebrow-sep">/</span>
          <span>Train Hard</span>
        </p>

        <h1 class="hero-headline" id="hero-headline">
          <span class="hero-hl-top">Push Your</span>
          <em class="hero-hl-accent ">Limits.</em>
         
        </h1>

        <p class="lead" id="hero-lead">
          Floor space, free weights, cardio zones, and expert coaching — everything you need to reach the next level.
        </p>

    <div class="hero-cta-row">
      <a href="register.php" class="btn btn-primary btn--lg" id="hero-cta-register">Avail Membership</a>
      <a href="about.php"    class="btn btn-ghost  btn--lg" id="hero-cta-about">Learn More</a>
      </div>

    </div><!-- /hero-content -->

    <div class="hero-scroll-hint" aria-hidden="true">
      <span></span>
      <small>Scroll</small>
    </div>

  </section>

  <!-- ═══════════════════════════════════════ FEATURES BAR ══ -->
  <div class="features-bar" id="features" role="list">
    <div class="feature-item" role="listitem">
      <span class="feature-icon" aria-hidden="true">🏋️</span>
      <span class="feature-label">Free Weights</span>
      <span class="feature-sub">Full rack access</span>
    </div>
    <div class="feature-item" role="listitem">
      <span class="feature-icon" aria-hidden="true">🏃</span>
      <span class="feature-label">Cardio Zone</span>
      <span class="feature-sub">Modern equipment</span>
    </div>
    <div class="feature-item" role="listitem">
      <span class="feature-icon" aria-hidden="true">🧑‍🏫</span>
      <span class="feature-label">Expert Coaches</span>
      <span class="feature-sub">1-on-1 sessions</span>
    </div>
    <div class="feature-item" role="listitem">
      <span class="feature-icon" aria-hidden="true">🔑</span>
      <span class="feature-label">Open Access</span>
      <span class="feature-sub">Flexible hours</span>
    </div>
    <div class="feature-item" role="listitem">
      <span class="feature-icon" aria-hidden="true">📊</span>
      <span class="feature-label">Track Progress</span>
      <span class="feature-sub">Member dashboard</span>
    </div>
  </div>

  <!-- ═══════════════════════════════════════ MEMBERSHIP ══ -->
  <section class="section-wrap" id="membership" aria-labelledby="membership-heading">

    <div class="editorial-heading">
      <div class="editorial-rule-row">
        <span class="editorial-tag">Plans</span>
        <span class="editorial-rule"></span>
        <span class="editorial-ornament" aria-hidden="true">✦</span>
      </div>
      <h2 class="editorial-title" id="membership-heading">Membership</h2>
    </div>

    <div class="grid-cards">

      <article class="card" id="plan-3mo">
        <div class="card-badge">Starter</div>
        <h3>3 Months</h3>
        <p class="price">₱6,000</p>
        <p>Great for trying the gym and building a consistent routine from scratch.</p>
      </article>

      <article class="card" id="plan-6mo">
        <div class="card-badge">Popular</div>
        <h3>6 Months</h3>
        <p class="price">₱9,000</p>
        <p>Stay consistent with a mid-length commitment and start seeing real results.</p>
      </article>

      <article class="card card--featured" id="plan-12mo">
        <h3>12 Months</h3>
        <p class="price">₱14,000</p>
        <p>Best value for dedicated members ready to transform their fitness long-term.</p>
      </article>

    </div>

    <div style="margin-top: 1.75rem; text-align: center;">
      <a href="register.php" class="btn btn-primary btn--lg" id="membership-cta">Get Started Today</a>
    </div>

  </section>

  <!-- ═══════════════════════════════════════ COACHING ══ -->
  <section class="section-wrap" id="coaching" aria-labelledby="coaching-heading">

    <div class="editorial-heading">
      <div class="editorial-rule-row">
        <span class="editorial-tag">1-on-1</span>
        <span class="editorial-rule"></span>
        <span class="editorial-ornament" aria-hidden="true">✦</span>
      </div>
      <h2 class="editorial-title" id="coaching-heading">Personal Coaching</h2>
    </div>

    <div class="grid-cards">

      <article class="card" id="pkg-starter">
        <div class="card-badge">Starter</div>
        <h3>6 Sessions</h3>
        <p class="price">₱5,000</p>
        <p>Focused blocks to learn form, build technique, and set a strong foundation.</p>
      </article>

      <article class="card" id="pkg-regular">
        <div class="card-badge">Regular</div>
        <h3>11 Sessions</h3>
        <p class="price">₱9,000</p>
        <p>Build consistent habits with your trainer and see measurable progress.</p>
      </article>

      <article class="card" id="pkg-intensive">
        <div class="card-badge">Intensive</div>
        <h3>18 Sessions</h3>
        <p class="price">₱13,000</p>
        <p>Deep dive into your goals with sustained, structured expert coaching.</p>
      </article>

    </div>

    <div style="margin-top: 1.75rem; text-align: center;">
      <a href="login.php" class="btn btn-ghost btn--lg" id="coaching-cta">Log in to book a coach</a>
    </div>

  </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
