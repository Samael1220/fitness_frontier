<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';
require_admin();

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_coach') {
    $fullName = trim((string) ($_POST['full_name'] ?? ''));
    $uploaded = process_coach_image_upload($_FILES['coach_image'] ?? null);

    if ($fullName === '' || strlen($fullName) > 120) {
        $_SESSION['admin_flash_error'] = 'Enter a valid coach name (max 120 characters).';
        header('Location: coaches.php');
        exit;
    }
    if ($uploaded === null) {
        $_SESSION['admin_flash_error'] = 'Choose a valid image file (JPG, PNG, GIF, or WebP, max 2 MB).';
        header('Location: coaches.php');
        exit;
    }

    try {
        $next = (int) $pdo->query('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM coaches')->fetchColumn();
        $ins = $pdo->prepare(
            'INSERT INTO coaches (full_name, image_file, sort_order) VALUES (?, ?, ?)'
        );
        $ins->execute([$fullName, $uploaded, $next]);
        $newId = (int) $pdo->lastInsertId();
        $_SESSION['admin_flash_ok'] = 'Coach added. Add up to three session packages on the next screen.';
        header('Location: coach_edit.php?coach_id=' . $newId);
        exit;
    } catch (Throwable $e) {
        delete_coach_uploaded_file($uploaded);
        $_SESSION['admin_flash_error'] = 'Could not add coach.';
        header('Location: coaches.php');
        exit;
    }
}

$coaches = [];
try {
    $coaches = $pdo->query(
        'SELECT c.coach_id, c.full_name, c.image_file, c.sort_order,
                (SELECT COUNT(*) FROM coach_packages p WHERE p.coach_id = c.coach_id) AS package_count,
                (SELECT GROUP_CONCAT(
                    CONCAT(p2.name, \' (\', p2.session_count, \' ses · ₱\', FORMAT(p2.price_php, 0), \')\')
                    ORDER BY p2.sort_order ASC, p2.package_id ASC SEPARATOR \' · \')
                 FROM coach_packages p2 WHERE p2.coach_id = c.coach_id) AS packs_summary
         FROM coaches c
         ORDER BY c.sort_order ASC, c.coach_id ASC'
    )->fetchAll();
} catch (Throwable $e) {
    $coaches = [];
}

$flashOk = $_SESSION['admin_flash_ok'] ?? '';
$flashErr = $_SESSION['admin_flash_error'] ?? '';
unset($_SESSION['admin_flash_ok'], $_SESSION['admin_flash_error']);

$adminNav = 'coaches';
$pageTitle = 'Coaches';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<main class="admin-main">
  <header class="admin-page-head">
    <div>
      <h1 class="admin-page-title">Coaches</h1>
      <p class="admin-page-lead">Trainer directory, session packages, and photo management.</p>
    </div>
  </header>

  <?php if ($flashOk !== ''): ?>
    <div class="alert alert-success"><?= h($flashOk) ?></div>
  <?php endif; ?>
  <?php if ($flashErr !== ''): ?>
    <div class="alert alert-error"><?= h($flashErr) ?></div>
  <?php endif; ?>

  <section class="admin-panel">
    <div class="admin-panel-head">
      <h2 class="admin-panel-title">All coaches</h2>
      <span class="admin-pill"><?= count($coaches) ?> total</span>
    </div>
    <?php if ($coaches === []): ?>
      <p class="admin-empty">No coaches yet. Add a trainer below — members will see them when booking.</p>
    <?php else: ?>
      <div class="admin-table-wrap admin-table-wrap--wide">
        <table class="admin-table admin-table--coaches">
          <thead>
            <tr>
              <th>Photo</th>
              <th>Name</th>
              <th>Session packages</th>
              <th>Packs</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($coaches as $c): ?>
              <tr>
                <td>
                  <img src="../pictures/<?= h($c['image_file']) ?>" alt="" class="admin-table-thumb" width="48" height="48">
                </td>
                <td><strong><?= h($c['full_name']) ?></strong></td>
                <td class="admin-cell-muted"><?= $c['packs_summary'] !== null && $c['packs_summary'] !== '' ? h((string) $c['packs_summary']) : '—' ?></td>
                <td><span class="admin-pill admin-pill--sm"><?= (int) $c['package_count'] ?> / <?= MAX_COACH_PACKAGES_PER_COACH ?></span></td>
                <td><a href="coach_edit.php?coach_id=<?= (int) $c['coach_id'] ?>" class="btn btn-ghost btn--table">Edit</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <section class="admin-panel">
    <div class="admin-panel-head">
      <h2 class="admin-panel-title">Add coach</h2>
    </div>
    <div class="form-card admin-form-narrow">
      <form method="post" action="coaches.php" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add_coach">
        <div class="form-group">
          <label for="full_name">Name</label>
          <input type="text" id="full_name" name="full_name" required maxlength="120" placeholder="Trainer name" autocomplete="off">
        </div>
        <div class="form-group">
          <label for="coach_image">Photo</label>
          <input type="file" id="coach_image" name="coach_image" accept="image/jpeg,image/png,image/gif,image/webp" required>
          <small class="form-hint">JPG, PNG, GIF, or WebP · max 2 MB · stored in <code>pictures/</code></small>
        </div>
        <button type="submit" class="btn btn-primary">Add coach</button>
      </form>
    </div>
  </section>

</main>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
