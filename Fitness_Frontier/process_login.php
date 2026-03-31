<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Please enter username and password.';
    header('Location: login.php');
    exit;
}

try {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT user_id, username, password_hash FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $row = $stmt->fetch();
} catch (Throwable $e) {
    $_SESSION['login_error'] = 'Database error. Import sql/fitness_frontier.sql and check config.';
    header('Location: login.php');
    exit;
}

if (!$row || !password_verify($password, $row['password_hash'])) {
    $_SESSION['login_error'] = 'Invalid username or password.';
    header('Location: login.php');
    exit;
}

$_SESSION['user_id'] = (int) $row['user_id'];
$_SESSION['username'] = $row['username'];
header('Location: dashboard.php');
exit;
