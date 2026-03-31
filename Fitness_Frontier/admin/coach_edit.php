<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';
require_admin();

$coachId = (int) ($_GET['coach_id'] ?? 0);
if ($coachId < 1) {
    $_SESSION['admin_flash_error'] = 'Invalid coach.';
    header('Location: coaches.php');
    exit;
}

$pdo = db();

function coach_orders_count(PDO $pdo, int $coachId): int
{
    $q = $pdo->prepare('SELECT COUNT(*) FROM user_coaching_orders WHERE coach_id = ?');
    $q->execute([$coachId]);

    return (int) $q->fetchColumn();
}

function package_orders_count(PDO $pdo, int $packageId): int
{
    $q = $pdo->prepare('SELECT COUNT(*) FROM user_coaching_orders WHERE package_id = ?');
    $q->execute([$packageId]);

    return (int) $q->fetchColumn();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'save_coach') {
        $postCoachId = (int) ($_POST['coach_id'] ?? 0);
        if ($postCoachId !== $coachId) {
            header('Location: coaches.php');
            exit;
        }
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $cur = $pdo->prepare('SELECT image_file FROM coaches WHERE coach_id = ? LIMIT 1');
        $cur->execute([$coachId]);
        $rowCur = $cur->fetch();
        $currentImage = $rowCur ? (string) $rowCur['image_file'] : '';

        $newUpload = process_coach_image_upload($_FILES['coach_image'] ?? null);
        if ($newUpload !== null) {
            $imageFile = $newUpload;
        } else {
            $imageFile = sanitize_coach_image_filename($currentImage);
        }

        if ($fullName === '' || strlen($fullName) > 120 || $imageFile === null) {
            if ($newUpload !== null) {
                delete_coach_uploaded_file($newUpload);
            }
            $_SESSION['admin_flash_error'] = 'Invalid name or picture. Upload a new image (JPG, PNG, GIF, WebP, max 2 MB) if the current file is missing.';
            header('Location: coach_edit.php?coach_id=' . $coachId);
            exit;
        }
        try {
            $u = $pdo->prepare('UPDATE coaches SET full_name = ?, image_file = ? WHERE coach_id = ?');
            $u->execute([$fullName, $imageFile, $coachId]);
            if ($newUpload !== null && $currentImage !== '' && $currentImage !== $imageFile) {
                delete_coach_uploaded_file($currentImage);
            }
            $_SESSION['admin_flash_ok'] = 'Coach updated.';
        } catch (Throwable $e) {
            if ($newUpload !== null) {
                delete_coach_uploaded_file($newUpload);
            }
            $_SESSION['admin_flash_error'] = 'Could not update coach.';
        }
        header('Location: coach_edit.php?coach_id=' . $coachId);
        exit;
    }

    if ($action === 'delete_coach') {
        $postCoachId = (int) ($_POST['coach_id'] ?? 0);
        if ($postCoachId !== $coachId) {
            header('Location: coaches.php');
            exit;
        }
        if (coach_orders_count($pdo, $coachId) > 0) {
            $_SESSION['admin_flash_error'] = 'Cannot delete a coach with existing member orders.';
            header('Location: coach_edit.php?coach_id=' . $coachId);
            exit;
        }
        try {
            $pdo->prepare('DELETE FROM coaches WHERE coach_id = ?')->execute([$coachId]);
            $_SESSION['admin_flash_ok'] = 'Coach removed.';
            header('Location: coaches.php');
            exit;
        } catch (Throwable $e) {
            $_SESSION['admin_flash_error'] = 'Could not delete coach.';
            header('Location: coach_edit.php?coach_id=' . $coachId);
            exit;
        }
    }

    if ($action === 'add_package') {
        $postCoachId = (int) ($_POST['coach_id'] ?? 0);
        if ($postCoachId !== $coachId) {
            header('Location: coaches.php');
            exit;
        }
        $name = trim((string) ($_POST['name'] ?? ''));
        $sessions = (int) ($_POST['session_count'] ?? 0);
        $price = (float) ($_POST['price_php'] ?? 0);
        if ($name === '' || strlen($name) > 64 || $sessions < 1 || $sessions > 999 || $price < 0) {
            $_SESSION['admin_flash_error'] = 'Invalid package fields.';
            header('Location: coach_edit.php?coach_id=' . $coachId);
            exit;
        }
        try {
            $st = $pdo->prepare('SELECT COUNT(*) FROM coach_packages WHERE coach_id = ?');
            $st->execute([$coachId]);
            $n = (int) $st->fetchColumn();
            if ($n >= MAX_COACH_PACKAGES_PER_COACH) {
                $_SESSION['admin_flash_error'] = 'This coach already has the maximum of ' . MAX_COACH_PACKAGES_PER_COACH . ' packages.';
                header('Location: coach_edit.php?coach_id=' . $coachId);
                exit;
            }
            $stSort = $pdo->prepare('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM coach_packages WHERE coach_id = ?');
            $stSort->execute([$coachId]);
            $sort = (int) $stSort->fetchColumn();
            $ins = $pdo->prepare(
                'INSERT INTO coach_packages (coach_id, name, session_count, price_php, sort_order)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $ins->execute([$coachId, $name, $sessions, $price, $sort]);
            $_SESSION['admin_flash_ok'] = 'Package added.';
        } catch (Throwable $e) {
            $_SESSION['admin_flash_error'] = 'Could not add package.';
        }
        header('Location: coach_edit.php?coach_id=' . $coachId);
        exit;
    }

    if ($action === 'update_package') {
        $postCoachId = (int) ($_POST['coach_id'] ?? 0);
        $packageId = (int) ($_POST['package_id'] ?? 0);
        if ($postCoachId !== $coachId || $packageId < 1) {
            header('Location: coaches.php');
            exit;
        }
        $own = $pdo->prepare('SELECT package_id FROM coach_packages WHERE package_id = ? AND coach_id = ? LIMIT 1');
        $own->execute([$packageId, $coachId]);
        if (!$own->fetch()) {
            $_SESSION['admin_flash_error'] = 'Package not found for this coach.';
            header('Location: coach_edit.php?coach_id=' . $coachId);
            exit;
        }
        $name = trim((string) ($_POST['name'] ?? ''));
        $sessions = (int) ($_POST['session_count'] ?? 0);
        $price = (float) ($_POST['price_php'] ?? 0);
        if ($name === '' || strlen($name) > 64 || $sessions < 1 || $sessions > 999 || $price < 0) {
            $_SESSION['admin_flash_error'] = 'Invalid package fields.';
            header('Location: coach_edit.php?coach_id=' . $coachId);
            exit;
        }
        try {
            $u = $pdo->prepare(
                'UPDATE coach_packages SET name = ?, session_count = ?, price_php = ? WHERE package_id = ? AND coach_id = ?'
            );
            $u->execute([$name, $sessions, $price, $packageId, $coachId]);
            $_SESSION['admin_flash_ok'] = 'Package updated.';
        } catch (Throwable $e) {
            $_SESSION['admin_flash_error'] = 'Could not update package.';
        }
        header('Location: coach_edit.php?coach_id=' . $coachId);
        exit;
    }

    if ($action === 'delete_package') {
        $postCoachId = (int) ($_POST['coach_id'] ?? 0);
        $packageId = (int) ($_POST['package_id'] ?? 0);
        if ($postCoachId !== $coachId || $packageId < 1) {
            header('Location: coaches.php');
            exit;
        }
        $own = $pdo->prepare('SELECT package_id FROM coach_packages WHERE package_id = ? AND coach_id = ? LIMIT 1');
        $own->execute([$packageId, $coachId]);
        if (!$own->fetch()) {
            $_SESSION['admin_flash_error'] = 'Package not found.';
            header('Location: coach_edit.php?coach_id=' . $coachId);
            exit;
        }
        if (package_orders_count($pdo, $packageId) > 0) {
            $_SESSION['admin_flash_error'] = 'Cannot delete a package that members have purchased.';
            header('Location: coach_edit.php?coach_id=' . $coachId);
            exit;
        }
        try {
            $pdo->prepare('DELETE FROM coach_packages WHERE package_id = ? AND coach_id = ?')->execute([$packageId, $coachId]);
            $_SESSION['admin_flash_ok'] = 'Package removed.';
        } catch (Throwable $e) {
            $_SESSION['admin_flash_error'] = 'Could not delete package.';
        }
        header('Location: coach_edit.php?coach_id=' . $coachId);
        exit;
    }

    header('Location: coach_edit.php?coach_id=' . $coachId);
    exit;
}

$coach = null;
$packages = [];
try {
    $c = $pdo->prepare('SELECT coach_id, full_name, image_file FROM coaches WHERE coach_id = ? LIMIT 1');
    $c->execute([$coachId]);
    $coach = $c->fetch();
    if ($coach) {
        $p = $pdo->prepare(
            'SELECT package_id, name, session_count, price_php, sort_order
             FROM coach_packages WHERE coach_id = ?
             ORDER BY sort_order ASC, package_id ASC'
        );
        $p->execute([$coachId]);
        $packages = $p->fetchAll();
    }
} catch (Throwable $e) {
    $coach = null;
}

if (!$coach) {
    $_SESSION['admin_flash_error'] = 'Coach not found.';
    header('Location: coaches.php');
    exit;
}

$flashOk = $_SESSION['admin_flash_ok'] ?? '';
$flashErr = $_SESSION['admin_flash_error'] ?? '';
unset($_SESSION['admin_flash_ok'], $_SESSION['admin_flash_error']);

$canDeleteCoach = coach_orders_count($pdo, $coachId) === 0;
$packageSlotsUsed = count($packages);
$canAddPackage = $packageSlotsUsed < MAX_COACH_PACKAGES_PER_COACH;

$adminNav = 'coaches';
$pageTitle = 'Edit coach';
require_once __DIR__ . '/../includes/admin_header.php';
?>
<main class="admin-main admin-main--narrow">
  <p class="admin-back"><a href="coaches.php" class="btn btn-ghost btn--sm">← Coaches</a></p>
  <header class="admin-page-head">
    <div>
      <h1 class="admin-page-title">Edit coach</h1>
      <p class="admin-page-lead">Update profile photo, name, and session packages.</p>
    </div>
  </header>

  <?php if ($flashOk !== ''): ?>
    <div class="alert alert-success"><?= h($flashOk) ?></div>
  <?php endif; ?>
  <?php if ($flashErr !== ''): ?>
    <div class="alert alert-error"><?= h($flashErr) ?></div>
  <?php endif; ?>

  <div class="form-card admin-panel" style="margin-bottom: 2rem;">
    <form method="post" action="coach_edit.php?coach_id=<?= $coachId ?>" enctype="multipart/form-data">
      <input type="hidden" name="action" value="save_coach">
      <input type="hidden" name="coach_id" value="<?= $coachId ?>">
      <div class="coach-edit-preview">
        <img src="../pictures/<?= h((string) $coach['image_file']) ?>" alt="" width="96" height="96" class="admin-table-thumb">
        <div class="form-group" style="flex: 1; min-width: 200px;">
          <label for="full_name">Name</label>
          <input type="text" id="full_name" name="full_name" required maxlength="120"
                 value="<?= h((string) $coach['full_name']) ?>">
        </div>
      </div>
      <div class="form-group">
        <label for="coach_image">Replace photo (optional)</label>
        <input type="file" id="coach_image" name="coach_image" accept="image/jpeg,image/png,image/gif,image/webp">
        <small class="form-hint">Leave empty to keep <code><?= h((string) $coach['image_file']) ?></code> · JPG, PNG, GIF, WebP · max 2 MB</small>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save coach</button>
      </div>
    </form>
    <?php if ($canDeleteCoach): ?>
      <form method="post" action="coach_edit.php?coach_id=<?= $coachId ?>" style="margin-top: 1rem;"
            onsubmit="return confirm('Delete this coach and all of their packages?');">
        <input type="hidden" name="action" value="delete_coach">
        <input type="hidden" name="coach_id" value="<?= $coachId ?>">
        <button type="submit" class="btn btn-ghost" style="border-color: #a03030; color: #ffb3b3;">Delete coach</button>
      </form>
    <?php else: ?>
      <p style="color: var(--muted); margin-top: 1rem; font-size: 0.9rem;">This coach has member orders and cannot be deleted.</p>
    <?php endif; ?>
  </div>

  <h2 class="section-title">Session packages (<?= $packageSlotsUsed ?> / <?= MAX_COACH_PACKAGES_PER_COACH ?>)</h2>
  <p style="color: var(--muted); font-size: 0.95rem;">Set the display name, session count, and price (₱) for each pack.</p>

  <?php foreach ($packages as $pkg): ?>
    <?php
      $pkgOrders = package_orders_count($pdo, (int) $pkg['package_id']);
    ?>
    <div class="form-card" style="margin-bottom: 1rem;">
      <form method="post" action="coach_edit.php?coach_id=<?= $coachId ?>">
        <input type="hidden" name="action" value="update_package">
        <input type="hidden" name="coach_id" value="<?= $coachId ?>">
        <input type="hidden" name="package_id" value="<?= (int) $pkg['package_id'] ?>">
        <div class="form-group">
          <label>Package name</label>
          <input type="text" name="name" required maxlength="64" value="<?= h((string) $pkg['name']) ?>">
        </div>
        <div class="form-group">
          <label>Sessions</label>
          <input type="number" name="session_count" required min="1" max="999" value="<?= (int) $pkg['session_count'] ?>">
        </div>
        <div class="form-group">
          <label>Price (PHP)</label>
          <input type="number" name="price_php" required min="0" step="0.01" value="<?= h((string) $pkg['price_php']) ?>">
        </div>
        <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center;">
          <button type="submit" class="btn btn-primary">Update package</button>
        </div>
      </form>
      <?php if ($pkgOrders === 0): ?>
        <form method="post" action="coach_edit.php?coach_id=<?= $coachId ?>" style="margin-top: 0.75rem;"
              onsubmit="return confirm('Remove this package?');">
          <input type="hidden" name="action" value="delete_package">
          <input type="hidden" name="coach_id" value="<?= $coachId ?>">
          <input type="hidden" name="package_id" value="<?= (int) $pkg['package_id'] ?>">
          <button type="submit" class="btn btn-ghost" style="font-size: 0.85rem;">Delete package</button>
        </form>
      <?php else: ?>
        <p style="color: var(--muted); margin-top: 0.75rem; font-size: 0.85rem;">Purchased by members — cannot delete.</p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

  <?php if ($canAddPackage): ?>
    <h3 class="section-title" style="font-size: 1.15rem;">Add package</h3>
    <div class="form-card">
      <form method="post" action="coach_edit.php?coach_id=<?= $coachId ?>">
        <input type="hidden" name="action" value="add_package">
        <input type="hidden" name="coach_id" value="<?= $coachId ?>">
        <div class="form-group">
          <label for="new_name">Package name</label>
          <input type="text" id="new_name" name="name" required maxlength="64" placeholder="Starter">
        </div>
        <div class="form-group">
          <label for="new_sessions">Sessions</label>
          <input type="number" id="new_sessions" name="session_count" required min="1" max="999" value="6">
        </div>
        <div class="form-group">
          <label for="new_price">Price (PHP)</label>
          <input type="number" id="new_price" name="price_php" required min="0" step="0.01" value="5000">
        </div>
        <button type="submit" class="btn btn-primary">Add package</button>
      </form>
    </div>
  <?php endif; ?>

</main>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
