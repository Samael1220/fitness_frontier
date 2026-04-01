<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
require_login();

$userId = current_user_id();
$username = (string) ($_SESSION['username'] ?? 'Member');

$flash = $_SESSION['flash_ok'] ?? '';
$flashErr = $_SESSION['flash_err'] ?? '';
unset($_SESSION['flash_ok'], $_SESSION['flash_err']);

$fullName = $username;
$active = null;
$pending = null;
$pastPayments = [];
$coachingPending = null;
$coachingHistory = [];
$coachingActiveOrders = [];
$coachingBlocked = false;

try {
    $pdo = db();

    $exp = $pdo->prepare(
        "UPDATE user_memberships SET status = 'expired'
         WHERE user_id = ? AND status = 'active' AND end_date IS NOT NULL AND end_date < CURDATE()"
    );
    $exp->execute([$userId]);

    $u = $pdo->prepare('SELECT full_name FROM users WHERE user_id = ? LIMIT 1');
    $u->execute([$userId]);
    $ur = $u->fetch();
    if ($ur) {
        $fullName = $ur['full_name'];
    }

    try {
        $stmt = $pdo->prepare(
            "SELECT um.membership_id, um.amount_paid, um.start_date, um.end_date, um.status,
                    um.paid_at, um.card_last_four, um.cancelled_at, um.days_used_at_cancel,
                    mp.name AS plan_name, mp.duration_months
             FROM user_memberships um
             JOIN membership_plans mp ON mp.plan_id = um.plan_id
             WHERE um.user_id = ?
             ORDER BY um.created_at DESC"
        );
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll();
    } catch (Throwable $e) {
        $stmt = $pdo->prepare(
            "SELECT um.membership_id, um.amount_paid, um.start_date, um.end_date, um.status,
                    um.paid_at, um.card_last_four, mp.name AS plan_name, mp.duration_months
             FROM user_memberships um
             JOIN membership_plans mp ON mp.plan_id = um.plan_id
             WHERE um.user_id = ?
             ORDER BY um.created_at DESC"
        );
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll();
    }

    $today = new DateTimeImmutable('today');
    foreach ($rows as $r) {
        if ($r['status'] === 'pending_payment' && $pending === null) {
            $pending = $r;
        }
    }

    foreach ($rows as $r) {
        if ($r['status'] !== 'active' || empty($r['end_date'])) {
            continue;
        }
        $end = new DateTimeImmutable($r['end_date']);
        if ($end >= $today) {
            $active = $r;
            break;
        }
    }

    foreach ($rows as $r) {
        if ($r['status'] === 'active') {
            continue;
        }
        if ($r['status'] === 'expired' && !empty($r['paid_at'])) {
            $pastPayments[] = $r;
        } elseif ($r['status'] === 'cancelled' && !empty($r['paid_at'])) {
            $pastPayments[] = $r;
        }
    }

    try {
        $coachingBlocked = user_blocked_from_new_coaching($pdo, $userId);

        $cp = $pdo->prepare(
            "SELECT o.order_id, o.amount_paid, p.name AS package_name, p.session_count,
                    c.full_name AS coach_name, c.image_file AS coach_image
             FROM user_coaching_orders o
             JOIN coach_packages p ON p.package_id = o.package_id
             JOIN coaches c ON c.coach_id = o.coach_id
             WHERE o.user_id = ? AND o.status = 'pending_payment'
             ORDER BY o.created_at DESC LIMIT 1"
        );
        $cp->execute([$userId]);
        $coachingPending = $cp->fetch() ?: null;

        $ca = $pdo->prepare(
            "SELECT o.order_id, o.sessions_remaining, c.coach_id, c.full_name AS coach_name,
                    c.image_file AS coach_image, p.name AS package_name, p.session_count
             FROM user_coaching_orders o
             JOIN coaches c ON c.coach_id = o.coach_id
             JOIN coach_packages p ON p.package_id = o.package_id
             WHERE o.user_id = ? AND o.status = 'completed'
               AND COALESCE(o.sessions_remaining, 0) > 0
             ORDER BY c.sort_order ASC, o.order_id ASC"
        );
        $ca->execute([$userId]);
        $coachingActiveOrders = $ca->fetchAll();

        try {
            $ch = $pdo->prepare(
                "SELECT o.order_id, o.status AS order_status, c.full_name AS coach_name, p.name AS package_name,
                        p.session_count, o.amount_paid, o.paid_at, o.sessions_remaining,
                        o.cancelled_at, o.sessions_used_at_cancel, o.days_used_at_cancel
                 FROM user_coaching_orders o
                 JOIN coaches c ON c.coach_id = o.coach_id
                 JOIN coach_packages p ON p.package_id = o.package_id
                 WHERE o.user_id = ?
                   AND (
                     o.status = 'cancelled'
                     OR (o.status = 'completed' AND o.paid_at IS NOT NULL
                         AND COALESCE(o.sessions_remaining, 0) = 0)
                   )
                 ORDER BY COALESCE(o.cancelled_at, o.paid_at) DESC"
            );
            $ch->execute([$userId]);
            $coachingHistory = $ch->fetchAll();
        } catch (Throwable $e) {
            $ch = $pdo->prepare(
                "SELECT o.order_id, o.status AS order_status, c.full_name AS coach_name, p.name AS package_name,
                        p.session_count, o.amount_paid, o.paid_at, o.sessions_remaining
                 FROM user_coaching_orders o
                 JOIN coaches c ON c.coach_id = o.coach_id
                 JOIN coach_packages p ON p.package_id = o.package_id
                 WHERE o.user_id = ? AND o.status = 'completed' AND o.paid_at IS NOT NULL
                   AND COALESCE(o.sessions_remaining, 0) = 0
                 ORDER BY o.paid_at DESC"
            );
            $ch->execute([$userId]);
            $coachingHistory = $ch->fetchAll();
        }
    } catch (Throwable $e) {
        // Older DB without coaching / new columns
    }
} catch (Throwable $e) {
    // show empty state
}

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section-wrap" style="padding-top: 1rem;">
    <div class="editorial-heading">
      <div class="editorial-rule-row">
        <span class="editorial-tag">Dashboard</span>
        <span class="editorial-rule"></span>
        <span class="editorial-ornament" aria-hidden="true">✦</span>
      </div>
      <h1 class="editorial-title" style="margin-top: 0;">Hi, <?= h($fullName) ?></h1>
    </div>

  <?php if ($flash !== ''): ?>
    <div class="alert alert-success"><?= h($flash) ?></div>
  <?php endif; ?>
  <?php if ($flashErr !== ''): ?>
    <div class="alert alert-error"><?= h($flashErr) ?></div>
  <?php endif; ?>

  <?php if ($pending !== null): ?>
    <div class="dashboard-banner renew">
      <h2>Payment pending</h2>
      <p class="dashboard-meta">
        Plan <strong><?= h($pending['plan_name']) ?></strong> — ₱<?= number_format((float) $pending['amount_paid'], 0) ?>.
        <a href="resume_payment.php">Complete payment</a>
      </p>
    </div>
  <?php endif; ?>

  <?php if ($coachingPending !== null): ?>
    <div class="dashboard-banner renew">
      <h2>Coaching payment pending</h2>
      <p class="dashboard-meta">
        <?php if (!empty($coachingPending['coach_image'])): ?>
          <img src="pictures/<?= h((string) $coachingPending['coach_image']) ?>"
               alt="<?= h((string) ($coachingPending['coach_name'] ?? '')) ?>" class="coach-pending-thumb" width="48" height="48">
        <?php endif; ?>
        Coach <strong><?= h((string) ($coachingPending['coach_name'] ?? '')) ?></strong>
        · package <strong><?= h($coachingPending['package_name']) ?></strong>
        (<?= (int) $coachingPending['session_count'] ?> sessions) —
        ₱<?= number_format((float) $coachingPending['amount_paid'], 0) ?>.
        <a href="resume_coaching_payment.php">Complete payment</a>
      </p>
      <form id="form-cancel-pending" method="post" action="process_cancel_coaching.php" class="dashboard-inline-form">
        <input type="hidden" name="order_id" value="<?= (int) $coachingPending['order_id'] ?>">
        <button type="button" class="btn btn-ghost btn--danger-outline" onclick="openCancelModal('Cancel Pending Coaching?', 'Are you sure you want to cancel this coaching checkout? You can book again afterward.', 'form-cancel-pending')">Cancel pending coaching</button>
      </form>
    </div>
  <?php endif; ?>

  <?php if ($active !== null): ?>
    <?php
    $end = new DateTimeImmutable($active['end_date']);
    $daysLeft = $today->diff($end)->days;
    ?>
    <div class="dashboard-banner">
      <h2>Active membership</h2>
      <p class="dashboard-meta">
        <strong><?= h($active['plan_name']) ?></strong> —
        valid through <strong><?= h($end->format('M j, Y')) ?></strong>
        (<strong><?= (int) $daysLeft ?></strong> day<?= $daysLeft === 1 ? '' : 's' ?> remaining).
      </p>
      <p class="dashboard-meta">Paid: ₱<?= number_format((float) $active['amount_paid'], 0) ?>
        <?php if (!empty($active['card_last_four'])): ?>
          · Card ending <?= h($active['card_last_four']) ?>
        <?php endif; ?>
      </p>
      <form id="form-cancel-membership" method="post" action="process_cancel_membership.php" class="dashboard-inline-form">
        <button type="button" class="btn btn-ghost btn--danger-outline" onclick="openCancelModal('Cancel Membership?', 'Are you sure you want to cancel your membership? You will lose remaining access. This will be recorded in your history.', 'form-cancel-membership')">Cancel membership</button>
      </form>
    </div>
  <?php elseif ($pending === null): ?>
    <div class="dashboard-banner renew">
      <h2>Please renew your membership</h2>
      <p class="dashboard-meta">
        You do not have an active membership right now. Pick a plan to get back on the floor.
      </p>
      <p style="margin-top: 1rem;">
        <a href="choose_membership.php" class="btn btn-primary">Avail / renew membership</a>
      </p>
    </div>
  <?php endif; ?>

  <?php if ($coachingActiveOrders !== []): ?>
    <div class="slash-divider" style="margin-top: 3rem;">
      <div class="slash-divider-inner">
        <span class="section-eyebrow">Active Training</span>
        <h2 class="section-title" style="margin: 0; padding: 0;">Your coaches</h2>
      </div>
    </div>
    <p style="color: var(--muted); font-size: 0.95rem; margin-top: -0.5rem;">
      Sessions remaining are updated by gym staff after each visit. When your count reaches zero, this package moves to history and you can book a new coach.
    </p>
    <div class="trainer-active-grid">
      <?php foreach ($coachingActiveOrders as $t): ?>
        <div class="trainer-active-card trainer-active-card--actions">
          <img src="pictures/<?= h((string) $t['coach_image']) ?>" alt="<?= h($t['coach_name']) ?>" class="trainer-thumb" width="72" height="72">
          <div class="trainer-active-body">
            <h3 style="margin: 0 0 0.35rem; font-size: 1.1rem;"><?= h($t['coach_name']) ?></h3>
            <p class="trainer-meta">
              <strong><?= (int) $t['sessions_remaining'] ?></strong> session<?= (int) $t['sessions_remaining'] === 1 ? '' : 's' ?> remaining
              · <?= h((string) $t['package_name']) ?> (<?= (int) $t['session_count'] ?> total)
            </p>
            <div class="trainer-action-row">
              <form id="form-cancel-coach-<?= (int) $t['order_id'] ?>" method="post" action="process_cancel_coaching.php" class="dashboard-inline-form">
                <input type="hidden" name="order_id" value="<?= (int) $t['order_id'] ?>">
                <button type="button" class="btn btn-ghost btn--sm btn--danger-outline" onclick="openCancelModal('Cancel Remaining Sessions?', 'Are you sure you want to cancel your remaining sessions with this coach? Your usage will be saved in history.', 'form-cancel-coach-<?= (int) $t['order_id'] ?>')">Cancel sessions</button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="slash-divider" style="margin-top: 3rem;">
    <div class="slash-divider-inner">
      <span class="section-eyebrow">Available Services</span>
      <h2 class="section-title" style="margin: 0; padding: 0;">Personal coaching</h2>
    </div>
  </div>
  <div class="dashboard-banner" style="margin-bottom: 1.5rem;">
    <?php if ($coachingBlocked): ?>
      <p class="dashboard-meta" style="margin-top: 0;">
        You already have an active coaching package or a pending coaching payment. Finish or cancel it before booking another coach.
      </p>
      <p style="margin-top: 1rem; margin-bottom: 0; color: var(--muted); font-size: 0.95rem;">
        The <strong>Avail a coach</strong> action is hidden until your current package ends or you cancel pending coaching.
      </p>
    <?php else: ?>
      <p class="dashboard-meta" style="margin-top: 0;">
        Choose your trainer, pick a session package, then complete the card checkout.
      </p>
      <p style="margin-top: 1rem; margin-bottom: 0;">
        <a href="choose_coach.php" class="btn btn-primary">Avail a coach</a>
      </p>
    <?php endif; ?>
  </div>

  <div class="slash-divider" style="margin-top: 4rem;">
    <div class="slash-divider-inner">
      <span class="section-eyebrow">Records</span>
      <h2 class="section-title" style="margin: 0; padding: 0;">Your membership history</h2>
    </div>
  </div>
  <?php if ($pastPayments === []): ?>
    <p style="color: var(--muted);">No past memberships yet.</p>
  <?php else: ?>
    <div class="grid-cards" style="grid-template-columns: 1fr;">
      <?php foreach ($pastPayments as $p): ?>
        <article class="card">
          <h3 style="margin-top: 0;"><?= h($p['plan_name']) ?></h3>
          <p class="dashboard-meta">
            Amount: <strong>₱<?= number_format((float) $p['amount_paid'], 0) ?></strong>
            · Status: <strong><?= h($p['status']) ?></strong>
            <?php if (!empty($p['paid_at'])): ?>
              · Paid <?= h((string) $p['paid_at']) ?>
            <?php endif; ?>
          </p>
          <?php if ($p['status'] === 'cancelled'): ?>
            <p class="dashboard-meta history-detail">
              <?php
                $du = $p['days_used_at_cancel'] ?? null;
                echo $du !== null && $du !== ''
                  ? 'Cancelled · <strong>' . (int) $du . '</strong> day' . ((int) $du === 1 ? '' : 's') . ' used'
                  : 'Cancelled';
              ?>
              <?php if (!empty($p['cancelled_at'])): ?>
                · <?= h((string) $p['cancelled_at']) ?>
              <?php endif; ?>
            </p>
          <?php endif; ?>
          <?php if (!empty($p['start_date']) && !empty($p['end_date'])): ?>
            <p class="dashboard-meta"><?= h($p['start_date']) ?> → <?= h($p['end_date']) ?></p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="slash-divider" style="margin-top: 4rem;">
    <div class="slash-divider-inner">
      <span class="section-eyebrow">Records</span>
      <h2 class="section-title" style="margin: 0; padding: 0;">Your coaching history</h2>
    </div>
  </div>
  <?php if ($coachingHistory === []): ?>
    <p style="color: var(--muted);">No completed or cancelled coaching yet.</p>
  <?php else: ?>
    <div class="grid-cards" style="grid-template-columns: 1fr;">
      <?php foreach ($coachingHistory as $c): ?>
        <?php
          $os = (string) $c['order_status'];
        ?>
        <article class="card">
          <h3 style="margin-top: 0;"><?= h($c['coach_name']) ?></h3>
          <p class="dashboard-meta">
            <?= h((string) $c['package_name']) ?> ·
            <?= (int) $c['session_count'] ?> sessions in package ·
            Paid <strong>₱<?= number_format((float) $c['amount_paid'], 0) ?></strong>
            <?php if (!empty($c['paid_at'])): ?>
              · <?= h((string) $c['paid_at']) ?>
            <?php endif; ?>
          </p>
          <?php if ($os === 'cancelled'): ?>
            <p class="dashboard-meta history-detail">
              <strong>Cancelled</strong>
              <?php
                $su = $c['sessions_used_at_cancel'] ?? null;
                $du = $c['days_used_at_cancel'] ?? null;
              ?>
              <?php if ($su !== null && $su !== ''): ?>
                · <strong><?= (int) $su ?></strong> session<?= (int) $su === 1 ? '' : 's' ?> used
              <?php endif; ?>
              <?php if ($du !== null && $du !== ''): ?>
                · <strong><?= (int) $du ?></strong> day<?= (int) $du === 1 ? '' : 's' ?> used
              <?php endif; ?>
              <?php if (!empty($c['cancelled_at'])): ?>
                · <?= h((string) $c['cancelled_at']) ?>
              <?php endif; ?>
            </p>
          <?php else: ?>
            <p class="dashboard-meta history-detail">
              <strong>Completed</strong> — all sessions used
            </p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  </section>
</main>

<div id="cancelModal" class="modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.85); z-index: 9999; padding: 1rem; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
  <div class="modal-content card" style="max-width: 420px; width: 100%; text-align: center; border: 1px solid var(--border-color); background: var(--surface);">
    <h3 id="modalTitle" style="margin-top: 0; margin-bottom: 0.5rem;">Confirm Action</h3>
    <p id="modalDesc" style="color: var(--muted); margin-bottom: 2rem; font-size: 0.95rem;">Are you sure?</p>
    <div style="display: flex; gap: 1rem; justify-content: center;">
      <button type="button" class="btn btn-ghost" onclick="closeCancelModal()" style="min-width: 100px;">Back</button>
      <button type="button" class="btn btn-primary" id="modalConfirmBtn" style="min-width: 100px; background: #dc2626; border-color: #dc2626; color: white;">Yes, Proceed</button>
    </div>
  </div>
</div>

<script>
let currentFormId = null;

function openCancelModal(title, desc, formId) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalDesc').textContent = desc;
    currentFormId = formId;
    
    const modal = document.getElementById('cancelModal');
    modal.style.display = 'flex';
    // Small animation effect
    modal.style.opacity = '0';
    setTimeout(() => {
        modal.style.transition = 'opacity 0.2s ease-in-out';
        modal.style.opacity = '1';
    }, 10);
}

function closeCancelModal() {
    const modal = document.getElementById('cancelModal');
    modal.style.opacity = '0';
    setTimeout(() => {
        modal.style.display = 'none';
        currentFormId = null;
    }, 200);
}

document.getElementById('modalConfirmBtn').addEventListener('click', function() {
    if (currentFormId) {
        // Change button state to prevent double clicks
        this.textContent = 'Processing...';
        this.style.opacity = '0.7';
        this.disabled = true;
        document.getElementById(currentFormId).submit();
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
