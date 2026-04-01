<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
$pageTitle = 'About';
$pageDesc  = 'Learn about Fitness Frontier — our story, our mission, and the team dedicated to helping you push your limits every single day.';
require_once __DIR__ . '/includes/header.php';
?>

<main>

  <!-- ═══════════════════════════════════════ PAGE HERO ══ -->
  <section class="about-hero section-wrap" id="about-hero" aria-label="About hero">

    <!-- Decorative glow -->
    <div class="about-hero-glow" aria-hidden="true"></div>

    <div class="about-hero-inner">

      <div class="editorial-heading">
        <div class="editorial-rule-row">
          <span class="editorial-tag">Our Story</span>
          <span class="editorial-rule"></span>
          <span class="editorial-ornament" aria-hidden="true">✦</span>
        </div>
        <h1 class="editorial-title" id="about-heading">About Fitness&nbsp;Frontier</h1>
      </div>

      <p class="about-lead">
        We're not just a gym — we're a training ground built for people who take their goals seriously.
        Fitness Frontier was founded in 2025 with a single belief: that access to quality equipment,
        expert coaching, and a driven community should be the standard, not the exception.
      </p>

      <div class="about-hero-cta">
        <a href="register.php" class="btn btn-primary btn--lg" id="about-cta-register">Join Today</a>
        <a href="index.php#membership" class="btn btn-ghost btn--lg" id="about-cta-plans">View Plans</a>
      </div>

    </div>
  </section>

  <!-- ═══════════════════════════════════════ STATS STRIP ══ -->
  <div class="about-stats-strip" id="about-stats" role="list">
    <div class="about-stat-item" role="listitem">
      <span class="about-stat-num">500<sup>+</sup></span>
      <span class="about-stat-lbl">Active Members</span>
    </div>
    <div class="about-stat-item" role="listitem">
      <span class="about-stat-num">10<sup>+</sup></span>
      <span class="about-stat-lbl">Certified Coaches</span>
    </div>
    <div class="about-stat-item" role="listitem">
      <span class="about-stat-num">3</span>
      <span class="about-stat-lbl">Training Zones</span>
    </div>
    <div class="about-stat-item" role="listitem">
      <span class="about-stat-num">6am–10pm</span>
      <span class="about-stat-lbl">Open Daily</span>
    </div>
  </div>

  <!-- ═══════════════════════════════════════ MISSION ══ -->
  <section class="section-wrap" id="our-mission" aria-labelledby="mission-heading">

    <div class="editorial-heading">
      <div class="editorial-rule-row">
        <span class="editorial-tag">Mission</span>
        <span class="editorial-rule"></span>
        <span class="editorial-ornament" aria-hidden="true">✦</span>
      </div>
      <h2 class="editorial-title" id="mission-heading">What Drives Us</h2>
    </div>

    <div class="about-mission-grid">

      <div class="about-mission-text">
        <p>
          At Fitness Frontier, the mission is clear: give every member the tools, space, and guidance
          they need to become the strongest version of themselves. We believe consistency beats talent,
          and that the right environment makes all the difference.
        </p>
        <p>
          From our first-timers figuring out the squat rack to seasoned athletes chasing competition PRs —
          everyone walks through the same doors. We invest in premium equipment, keep our floors clean and
          uncrowded, and staff coaches who genuinely care about your progress.
        </p>
        <p>
          Fitness isn't a phase. It's a frontier you push every day.
        </p>
      </div>

      <div class="about-values-list">
        <div class="about-value-item" id="value-discipline">
          <span class="about-value-icon" aria-hidden="true">⚡</span>
          <div>
            <strong>Discipline Over Motivation</strong>
            <p>Motivation fades. We build habits that last through systems, structure, and accountability.</p>
          </div>
        </div>
        <div class="about-value-item" id="value-community">
          <span class="about-value-icon" aria-hidden="true">🤝</span>
          <div>
            <strong>Community First</strong>
            <p>A gym is only as good as its people. We cultivate a culture of mutual respect and encouragement.</p>
          </div>
        </div>
        <div class="about-value-item" id="value-quality">
          <span class="about-value-icon" aria-hidden="true">🎯</span>
          <div>
            <strong>Quality Equipment</strong>
            <p>Every machine, every barbell, every mat is maintained to the highest standard — no excuses.</p>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ═══════════════════════════════════════ FACILITIES ══ -->
  <section class="section-wrap" id="facilities" aria-labelledby="facilities-heading">

    <div class="editorial-heading">
      <div class="editorial-rule-row">
        <span class="editorial-tag">The Floor</span>
        <span class="editorial-rule"></span>
        <span class="editorial-ornament" aria-hidden="true">✦</span>
      </div>
      <h2 class="editorial-title" id="facilities-heading">Our Facilities</h2>
    </div>

    <div class="grid-cards">

      <article class="card" id="facility-weights">
        <div class="card-badge">Strength Zone</div>
        <h3>Free Weights & Racks</h3>
        <p>Full set of barbells, dumbbells up to 50kg, squat racks, and bench stations. Proper spacing — no crowding.</p>
      </article>

      <article class="card" id="facility-cardio">
        <div class="card-badge">Cardio Zone</div>
        <h3>Modern Cardio</h3>
        <p>Treadmills, assault bikes, rowing machines, and stair climbers — all commercial-grade and regularly serviced.</p>
      </article>

      <article class="card" id="facility-functional">
        <div class="card-badge">Functional Zone</div>
        <h3>Functional Training</h3>
        <p>Turf lanes, battle ropes, TRX suspension trainers, plyometric boxes, and kettlebells for full-range workouts.</p>
      </article>

    </div>
  </section>

  <!-- ═══════════════════════════════════════ COACHING ══ -->
  <section class="section-wrap" id="about-coaching" aria-labelledby="about-coaching-heading">

    <div class="editorial-heading">
      <div class="editorial-rule-row">
        <span class="editorial-tag">Expertise</span>
        <span class="editorial-rule"></span>
        <span class="editorial-ornament" aria-hidden="true">✦</span>
      </div>
      <h2 class="editorial-title" id="about-coaching-heading">Expert Coaching</h2>
    </div>

    <div class="about-coaching-wrap">
      <p class="about-coaching-lead">
        Our coaches hold nationally recognized certifications in strength & conditioning, sports nutrition,
        and functional movement. They don't just count your reps — they study your mechanics, adapt your
        program, and push you toward results that stick.
      </p>

      <div class="grid-cards">
        <article class="card" id="coach-feature-form">
          <div class="card-badge">Technique</div>
          <h3>Form First</h3>
          <p>Safety and efficiency from day one. Our coaches break down every lift so you train smarter and stay injury-free.</p>
        </article>
        <article class="card" id="coach-feature-programming">
          <div class="card-badge">Structure</div>
          <h3>Custom Programming</h3>
          <p>No cookie-cutter workouts. Your plan is built around your body, your schedule, and your specific goals.</p>
        </article>
        <article class="card card--featured" id="coach-feature-accountability">
          <h3>Accountability</h3>
          <p>Regular check-ins, progress tracking, and real-time adjustments keep you on course, every session.</p>
        </article>
      </div>

      <div style="margin-top: 1.75rem; text-align: center;">
        <a href="login.php" class="btn btn-ghost btn--lg" id="about-coach-cta">Log in to book a session →</a>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════════════ CTA BANNER ══ -->
  <section class="about-cta-banner" id="about-final-cta" aria-label="Call to action">
    <div class="about-cta-inner">
      <p class="about-cta-eyebrow">
        <span class="eyebrow-dot"></span>
        Ready to Start
      </p>
      <h2 class="about-cta-title">Your Frontier Awaits.</h2>
      <p class="about-cta-sub">
        Flexible memberships. Expert coaches. No contracts. Just results.
      </p>
      <div class="about-cta-actions">
        <a href="register.php" class="btn btn-primary btn--lg" id="about-final-register">Become a Member</a>
        <a href="index.php" class="btn btn-ghost btn--lg" id="about-final-home">Back to Home</a>
      </div>
    </div>
  </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
