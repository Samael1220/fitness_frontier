<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = strtolower(trim((string) ($_POST['email'] ?? '')));
$password = (string) ($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    $_SESSION['admin_login_error'] = 'Enter email and password.';
    header('Location: login.php');
    exit;
}

try {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT admin_id, email, password_hash FROM admins WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $row = $stmt->fetch();
} catch (Throwable $e) {
    $_SESSION['admin_login_error'] = 'Database error. Import sql/fitness_frontier.sql.';
    header('Location: login.php');
    exit;
}

if (!$row || !password_verify($password, $row['password_hash'])) {
    $_SESSION['admin_login_error'] = 'Invalid email or password.';
    header('Location: login.php');
    exit;
}

$_SESSION['admin_id'] = (int) $row['admin_id'];
$_SESSION['admin_email'] = (string) $row['email'];
header('Location: index.php');
exit;
