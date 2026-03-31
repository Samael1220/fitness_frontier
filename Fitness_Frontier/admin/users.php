<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';
require_admin();

$pdo = db();

/**
 * @param list<array<string, string|int|null>> $rows
 */
function admin_membership_label(array $rows): string
{
    foreach ($rows as $r) {
        if (($r['status'] ?? '') === 'active') {
            return $r['plan_name'] . ' — active';
        }
    }
    foreach ($rows as $r) {
        if (($r['status'] ?? '') === 'pending_payment') {
            return $r['plan_name'] . ' — pending payment';
        }
    }
    foreach ($rows as $r) {
        if (($r['status'] ?? '') === 'cancelled') {
            $line = $r['plan_name'] . ' — cancelled';
            $d = $r['days_used_at_cancel'] ?? null;
            if ($d !== null && $d !== '') {
                $line .= ' (' . (int) $d . ' days used)';
            }

            return $line;
        }
    }
    foreach ($rows as $r) {
        if (($r['status'] ?? '') === 'expired') {
            return $r['plan_name'] . ' — expired';
        }
    }
    if ($rows !== []) {
        $r = $rows[0];

        return $r['plan_name'] . ' — ' . (string) ($r['status'] ?? '');
    }

    return '—';
}

$users = [];
$membershipsByUser = [];
$coachingByUser = [];

try {
    $users = $pdo->query(
        'SELECT user_id, username, full_name, email, created_at FROM users ORDER BY created_at DESC, user_id DESC'
    )->fetchAll();
} catch (Throwable $e) {
    $users = [];
}

try {
    $m = $pdo->query(
        'SELECT um.user_id, mp.name AS plan_name, um.status, um.days_used_at_cancel, um.cancelled_at
         FROM user_memberships um
         INNER JOIN membership_plans mp ON mp.plan_id = um.plan_id
         ORDER BY um.user_id ASC, um.membership_id DESC'
    )->fetchAll();
} catch (Throwable $e) {
    $m = $pdo->query(
        'SELECT um.user_id, mp.name AS plan_name, um.status
         FROM user_memberships um
         INNER JOIN membership_plans mp ON mp.plan_id = um.plan_id
         ORDER BY um.user_id ASC, um.membership_id DESC'
    )->fetchAll();
}
foreach ($m as $row) {
    $uid = (int) $row['user_id'];
    if (!isset($membershipsByUser[$uid])) {
        $membershipsByUser[$uid] = [];
    }
    $membershipsByUser[$uid][] = [
        'plan_name' => (string) $row['plan_name'],
        'status' => (string) $row['status'],
        'days_used_at_cancel' => $row['days_used_at_cancel'] ?? null,
        'cancelled_at' => $row['cancelled_at'] ?? null,
    ];
}

try {
    $co = $pdo->query(
        'SELECT o.user_id, c.full_name AS coach_name, cp.name AS pkg_name,
                o.sessions_remaining, o.status AS order_status, o.order_id,
                o.sessions_used_at_cancel, o.days_used_at_cancel, o.cancelled_at
         FROM user_coaching_orders o
         INNER JOIN coaches c ON c.coach_id = o.coach_id
         INNER JOIN coach_packages cp ON cp.package_id = o.package_id
         WHERE o.status IN (\'pending_payment\', \'completed\', \'cancelled\')
         ORDER BY o.user_id ASC, o.order_id DESC'
    )->fetchAll();
} catch (Throwable $e) {
    try {
        $co = $pdo->query(
            'SELECT o.user_id, c.full_name AS coach_name, cp.name AS pkg_name,
                    o.sessions_remaining, o.status AS order_status, o.order_id
             FROM user_coaching_orders o
             INNER JOIN coaches c ON c.coach_id = o.coach_id
             INNER JOIN coach_packages cp ON cp.package_id = o.package_id
             WHERE o.status IN (\'pending_payment\', \'completed\')
             ORDER BY o.user_id ASC, o.order_id DESC'
        )->fetchAll();
    } catch (Throwable $e2) {
        $co = [];
    }
}
foreach ($co as $row) {
    $uid = (int) $row['user_id'];
    if (!isset($coachingByUser[$uid])) {
        $coachingByUser[$uid] = [];
    }
    $coachingByUser[$uid][] = $row;
}

$flashOk = $_SESSION['admin_flash_ok'] ?? '';
$flashErr = $_SESSION['admin_flash_error'] ?? '';
unset($_SESSION['admin_flash_ok'], $_SESSION['admin_flash_error']);

$adminNav = 'users';
$pageTitle = 'Members';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<main class="admin-main">
  <header class="admin-page-head">
    <div>
      <h1 class="admin-page-title">Members</h1>
      <p class="admin-page-lead">Registered users, membership status, coaching purchases, and cancellations. Deduct coaching sessions after each member visit.</p>
    </div>
    <span class="admin-pill"><?= count($users) ?> registered</span>
  </header>

  <?php if ($flashOk !== ''): ?>
    <div class="alert alert-success"><?= h($flashOk) ?></div>
  <?php endif; ?>
  <?php if ($flashErr !== ''): ?>
    <div class="alert alert-error"><?= h($flashErr) ?></div>
  <?php endif; ?>

  <section class="admin-panel">
    <?php if ($users === []): ?>
      <p class="admin-empty">No members yet. New registrations will appear here with plan and coaching activity.</p>
    <?php else: ?>
      <div class="admin-table-wrap admin-table-wrap--wide">
        <table class="admin-table admin-table--members">
          <thead>
            <tr>
              <th>Member</th>
              <th>Email</th>
              <th>Membership</th>
              <th>Coaching</th>
              <th>Joined</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $u): ?>
              <?php
                $uid = (int) $u['user_id'];
                $memRows = $membershipsByUser[$uid] ?? [];
                $memLabel = admin_membership_label($memRows);
                $coachRows = $coachingByUser[$uid] ?? [];
              ?>
              <tr>
                <td>
                  <strong><?= h((string) $u['full_name']) ?></strong>
                  <div class="admin-cell-sub">@<?= h((string) $u['username']) ?></div>
                </td>
                <td class="admin-cell-muted"><?= h((string) $u['email']) ?></td>
                <td><?= $memLabel === '—' ? '<span class="admin-cell-muted">—</span>' : h($memLabel) ?></td>
                <td class="admin-coaching-cell">
                  <?php if ($coachRows === []): ?>
                    <span class="admin-cell-muted">—</span>
                  <?php else: ?>
                    <ul class="admin-coach-list">
                      <?php foreach ($coachRows as $cr): ?>
                        <?php
                          $os = (string) $cr['order_status'];
                          if ($os === 'pending_payment') {
                              $sessLine = 'awaiting payment';
                          } elseif ($os === 'cancelled') {
                              $sessLine = 'cancelled';
                              $su = $cr['sessions_used_at_cancel'] ?? null;
                              $du = $cr['days_used_at_cancel'] ?? null;
                              if ($su !== null && $su !== '') {
                                  $sessLine .= ' · ' . (int) $su . ' sess. used';
                              }
                              if ($du !== null && $du !== '') {
                                  $sessLine .= ' · ' . (int) $du . ' days';
                              }
                          } else {
                              $left = $cr['sessions_remaining'];
                              if ($left !== null && (int) $left === 0) {
                                  $sessLine = 'completed (all sessions used)';
                              } else {
                                  $sessLine = $left !== null
                                    ? (int) $left . ' session' . ((int) $left !== 1 ? 's' : '') . ' left'
                                    : '—';
                              }
                          }
                          $showDeduct = $os === 'completed'
                            && isset($cr['sessions_remaining'])
                            && (int) $cr['sessions_remaining'] > 0;
                        ?>
                        <li class="admin-coach-row">
                          <span class="admin-coach-name"><?= h((string) $cr['coach_name']) ?></span>
                          <span class="admin-cell-muted"> · <?= h((string) $cr['pkg_name']) ?></span>
                          <span class="admin-session-badge"><?= h($sessLine) ?></span>
                          <?php if ($showDeduct): ?>
                            <form method="post" action="process_deduct_coaching_session.php" class="admin-deduct-form"
                                  onsubmit="return confirm('Deduct one session for this member?');">
                              <input type="hidden" name="order_id" value="<?= (int) $cr['order_id'] ?>">
                              <button type="submit" class="btn btn-primary btn--sm">Deduct 1 session</button>
                            </form>
                          <?php endif; ?>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  <?php endif; ?>
                </td>
                <td class="admin-cell-muted admin-nowrap"><?= h(date('M j, Y', strtotime((string) $u['created_at']))) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</main>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
