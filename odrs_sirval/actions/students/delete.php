<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_only.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/admin/students.php');
    exit;
}

$studentId = $_POST['student_id'] ?? '';

$stmt = $pdo->prepare("SELECT full_name FROM students WHERE student_id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    $_SESSION['error'] = 'Student not found.';
    header('Location: ' . BASE_URL . '/admin/students.php');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM students WHERE student_id = ?");
$stmt->execute([$studentId]);

$_SESSION['success'] = htmlspecialchars($student['full_name']) . ' has been deleted.';
header('Location: ' . BASE_URL . '/admin/students.php');
exit;
