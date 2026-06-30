<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/student/profile.php');
    exit;
}

$studentId       = $_SESSION['user_id'];
$newUsername     = trim($_POST['username'] ?? '');
$newPassword     = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';
$currentPassword = $_POST['current_password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

$_SESSION['old_username'] = $newUsername;

$hasError = false;

if ($newUsername === '') {
    $_SESSION['error_username'] = 'Username cannot be empty.';
    $hasError = true;
}

if ($currentPassword === '' || !password_verify($currentPassword, $student['password'])) {
    $_SESSION['error_current_password'] = 'Current password is incorrect.';
    $hasError = true;
}

$isChangingPassword = ($newPassword !== '' || $confirmPassword !== '');
if ($isChangingPassword) {
    if (strlen($newPassword) < 6) {
        $_SESSION['error_new_password'] = 'New password must be at least 6 characters.';
        $hasError = true;
    } elseif ($newPassword !== $confirmPassword) {
        $_SESSION['error_new_password'] = 'New password and confirmation do not match.';
        $hasError = true;
    }
}

if (!$hasError && $newUsername !== $student['username']) {
    $stmt = $pdo->prepare("SELECT student_id FROM students WHERE username = ? AND student_id != ?");
    $stmt->execute([$newUsername, $studentId]);
    if ($stmt->fetch()) {
        $_SESSION['error_username'] = 'That username is already taken.';
        $hasError = true;
    }
}

if ($hasError) {
    header('Location: ' . BASE_URL . '/student/profile.php');
    exit;
}

if ($isChangingPassword) {
    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE students SET username = ?, password = ? WHERE student_id = ?");
    $stmt->execute([$newUsername, $hashed, $studentId]);
} else {
    $stmt = $pdo->prepare("UPDATE students SET username = ? WHERE student_id = ?");
    $stmt->execute([$newUsername, $studentId]);
}

unset($_SESSION['old_username']);
$_SESSION['success'] = 'Your account details have been updated.';
header('Location: ' . BASE_URL . '/student/profile.php');
exit;
