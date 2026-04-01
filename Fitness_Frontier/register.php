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
<main class="page-narrow" style="max-width: 480px; position: relative; padding-top: 4rem;">

  <!-- Subtle background grid lines for kinetic texture -->
  <div class="hero-grid-lines" aria-hidden="true" style="opacity: 0.4;">
    <span></span><span></span><span></span><span></span>
  </div>

  <div style="position: relative; z-index: 1;">
    <div class="editorial-heading" style="justify-content: center; text-align: center; margin-bottom: 2rem; animation: fadeDown 0.6s ease both;">
      <div class="editorial-rule-row" style="justify-content: center;">
        <span class="editorial-tag">Join</span>
        <span class="editorial-rule" style="flex: 0 1 40px;"></span>
        <span class="editorial-ornament" aria-hidden="true">✦</span>
      </div>
      <h1 class="editorial-title" style="font-size: 2.5rem; text-align: center;">Create Account</h1>
      <p style="color: var(--muted); margin-top: 0.5rem; font-family: var(--font-body); max-width: 20rem; margin-inline: auto;">
        Register to pick a membership and complete your payment.
      </p>
    </div>

    <?php if ($error !== ''): ?>
      <div class="alert alert-error" style="animation: fadeDown 0.6s 0.1s ease both;"><?= h($error) ?></div>
    <?php endif; ?>

    <div class="form-card" style="animation: fadeDown 0.6s 0.2s ease both;">
      <form method="post" action="process_register.php" autocomplete="on">
        <div class="form-group">
          <label for="full_name">Full name</label>
          <input type="text" id="full_name" name="full_name" required maxlength="120"
                 value="<?= h($old['full_name'] ?? '') ?>" placeholder="e.g. Jane Doe">
        </div>
        
        <div class="form-group">
          <label for="email">Email address</label>
          <input type="email" id="email" name="email" required maxlength="120"
                 value="<?= h($old['email'] ?? '') ?>" placeholder="you@example.com">

        </div>
        
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" required maxlength="50"
                 value="<?= h($old['username'] ?? '') ?>" placeholder="Choose a unique handle">
        </div>
        
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required minlength="6" placeholder="At least 6 characters">
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.25rem; height: 3rem; font-size: 1rem;">
          Continue — pick plan
        </button>
      </form>
      
      <p class="form-hint" style="text-align: center; margin-top: 1.5rem; color: var(--muted); font-size: 0.85rem;">
        Already a member? <a href="login.php" style="color: var(--orange); font-weight: 600;">Log in</a>
      </p>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
