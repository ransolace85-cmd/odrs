<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

$role     = $_POST['role'] ?? '';
$loginId  = trim($_POST['login_id'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

if ($loginId === '' || $password === '' || !in_array($role, ['student', 'admin'], true)) {
    $_SESSION['error'] = 'Please fill out all fields.';
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

if ($role === 'admin') {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$loginId]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE username = ? OR email = ?");
    $stmt->execute([$loginId, $loginId]);
}
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['error'] = 'Invalid credentials. Please try again.';
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

$_SESSION['role']          = $role;
$_SESSION['full_name']     = $user['full_name'];
$_SESSION['last_activity'] = time();

if ($role === 'admin') {
    $_SESSION['user_id'] = $user['admin_id'];
} else {
    $_SESSION['user_id'] = $user['student_id'];
}

if ($remember) {
    $token = bin2hex(random_bytes(32));
    $expires = time() + (30 * 24 * 60 * 60);

    if ($role === 'admin') {
        $stmt = $pdo->prepare("UPDATE admins SET remember_token = ? WHERE admin_id = ?");
        $stmt->execute([$token, $user['admin_id']]);
    } else {
        $stmt = $pdo->prepare("UPDATE students SET remember_token = ? WHERE student_id = ?");
        $stmt->execute([$token, $user['student_id']]);
    }

    setcookie('remember_token', $token, $expires, '/', '', false, true);
    setcookie('remember_role', $role, $expires, '/', '', false, true);
}

$target = ($role === 'admin') ? '/admin/dashboard.php' : '/student/dashboard.php';
header('Location: ' . BASE_URL . $target);
exit;
