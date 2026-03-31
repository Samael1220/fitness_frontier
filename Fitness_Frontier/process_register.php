<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$fullName = trim((string) ($_POST['full_name'] ?? ''));
$email    = trim((string) ($_POST['email'] ?? ''));
$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

$_SESSION['register_old'] = [
    'full_name' => $fullName,
    'email'     => $email,
    'username'  => $username,
];

if ($fullName === '' || $email === '' || $username === '' || strlen($password) < 6) {
    $_SESSION['register_error'] = 'Please fill all fields. Password must be at least 6 characters.';
    header('Location: register.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['register_error'] = 'Please enter a valid email.';
    header('Location: register.php');
    exit;
}

try {
    $pdo = db();
    $stmt = $pdo->prepare(
        'INSERT INTO users (username, email, password_hash, full_name) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([
        $username,
        $email,
        password_hash($password, PASSWORD_DEFAULT),
        $fullName,
    ]);
    $userId = (int) $pdo->lastInsertId();
} catch (PDOException $e) {
    if ((int) $e->errorInfo[1] === 1062) {
        $_SESSION['register_error'] = 'Username or email is already registered.';
    } else {
        $_SESSION['register_error'] = 'Could not register. Import sql/fitness_frontier.sql and check MySQL.';
    }
    header('Location: register.php');
    exit;
}

unset($_SESSION['register_old']);
$_SESSION['user_id'] = $userId;
$_SESSION['username'] = $username;
header('Location: choose_membership.php');
exit;
