<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

unset($_SESSION['admin_id'], $_SESSION['admin_email']);
header('Location: login.php');
exit;
