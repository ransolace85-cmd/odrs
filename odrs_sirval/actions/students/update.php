<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_only.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/admin/students.php');
    exit;
}

$studentId      = $_POST['student_id'] ?? '';
$schoolId       = trim($_POST['school_id'] ?? '');
$fullName       = trim($_POST['full_name'] ?? '');
$course         = trim($_POST['course'] ?? '');
$yearLevel      = trim($_POST['year_level'] ?? '');
$email          = trim($_POST['email'] ?? '');
$contactNumber  = trim($_POST['contact_number'] ?? '');
$username       = trim($_POST['username'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    die("Student not found");
}

$_SESSION['old_school_id']      = $schoolId;
$_SESSION['old_full_name']      = $fullName;
$_SESSION['old_course']         = $course;
$_SESSION['old_year_level']     = $yearLevel;
$_SESSION['old_email']          = $email;
$_SESSION['old_contact_number'] = $contactNumber;
$_SESSION['old_username']       = $username;

$hasError = false;

if ($schoolId === '') {
    $_SESSION['error_school_id'] = 'School ID is required.';
    $hasError = true;
}
if ($fullName === '') {
    $_SESSION['error_full_name'] = 'Full name is required.';
    $hasError = true;
}
if ($course === '') {
    $_SESSION['error_course'] = 'Course is required.';
    $hasError = true;
}
if ($yearLevel === '') {
    $_SESSION['error_year_level'] = 'Year level is required.';
    $hasError = true;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_email'] = 'Please enter a valid email address.';
    $hasError = true;
}
if ($contactNumber === '') {
    $_SESSION['error_contact_number'] = 'Contact number is required.';
    $hasError = true;
}
if ($username === '') {
    $_SESSION['error_username'] = 'Username is required.';
    $hasError = true;
}

if (!$hasError) {
    $stmt = $pdo->prepare("
        SELECT student_id FROM students
        WHERE (school_id = ? OR email = ? OR username = ?) AND student_id != ?
    ");
    $stmt->execute([$schoolId, $email, $username, $studentId]);
    if ($stmt->fetch()) {
        $_SESSION['error_username'] = 'School ID, email, or username is already used by another student.';
        $hasError = true;
    }
}

if ($hasError) {
    header('Location: ' . BASE_URL . '/admin/students/edit.php?id=' . $studentId);
    exit;
}

$stmt = $pdo->prepare("
    UPDATE students
    SET school_id = ?, full_name = ?, course = ?, year_level = ?, email = ?, contact_number = ?, username = ?
    WHERE student_id = ?
");
$stmt->execute([$schoolId, $fullName, $course, $yearLevel, $email, $contactNumber, $username, $studentId]);

unset(
    $_SESSION['old_school_id'], $_SESSION['old_full_name'], $_SESSION['old_course'],
    $_SESSION['old_year_level'], $_SESSION['old_email'], $_SESSION['old_contact_number'],
    $_SESSION['old_username']
);

$_SESSION['success'] = 'Student information updated successfully.';
header('Location: ' . BASE_URL . '/admin/students.php');
exit;
