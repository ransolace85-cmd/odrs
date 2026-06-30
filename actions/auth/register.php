<?php
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/register.php');
    exit;
}

$school_id        = trim($_POST['school_id'] ?? '');
$full_name        = trim($_POST['full_name'] ?? '');
$course           = trim($_POST['course'] ?? '');
$year_level       = trim($_POST['year_level'] ?? '');
$email            = trim($_POST['email'] ?? '');
$contact_number   = trim($_POST['contact_number'] ?? '');
$username         = trim($_POST['username'] ?? '');
$password         = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

$_SESSION['old_school_id']      = $school_id;
$_SESSION['old_full_name']      = $full_name;
$_SESSION['old_course']         = $course;
$_SESSION['old_year_level']     = $year_level;
$_SESSION['old_email']          = $email;
$_SESSION['old_contact_number'] = $contact_number;
$_SESSION['old_username']       = $username;

$hasError = false;

if ($school_id === '') {
    $_SESSION['error_school_id'] = 'School ID is required.';
    $hasError = true;
}
if ($full_name === '') {
    $_SESSION['error_full_name'] = 'Full name is required.';
    $hasError = true;
}
if ($course === '') {
    $_SESSION['error_course'] = 'Course is required.';
    $hasError = true;
}
if ($year_level === '') {
    $_SESSION['error_year_level'] = 'Year level is required.';
    $hasError = true;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_email'] = 'Please enter a valid email address.';
    $hasError = true;
}
if ($contact_number === '') {
    $_SESSION['error_contact_number'] = 'Contact number is required.';
    $hasError = true;
}
if ($username === '') {
    $_SESSION['error_username'] = 'Username is required.';
    $hasError = true;
}
if (strlen($password) < 8) {
    $_SESSION['error_password'] = 'Password must be at least 8 characters.';
    $hasError = true;
} elseif (!preg_match('/[A-Z]/', $password)) {
    $_SESSION['error_password'] = 'Password must contain at least one uppercase letter.';
    $hasError = true;
} elseif (!preg_match('/[0-9]/', $password)) {
    $_SESSION['error_password'] = 'Password must contain at least one number.';
    $hasError = true;
} elseif (!preg_match('/[^a-zA-Z0-9]/', $password)) {
    $_SESSION['error_password'] = 'Password must contain at least one special character.';
    $hasError = true;
} elseif ($password !== $confirm_password) {
    $_SESSION['error_password'] = 'Passwords do not match.';
    $hasError = true;
}

if (!$hasError) {
    $stmt = $pdo->prepare("SELECT student_id FROM students WHERE school_id = ? OR email = ? OR username = ?");
    $stmt->execute([$school_id, $email, $username]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $pdo->prepare("SELECT school_id, email, username FROM students WHERE student_id = ?");
        $stmt->execute([$existing['student_id']]);
        $row = $stmt->fetch();

        if ($row['school_id'] === $school_id) {
            $_SESSION['error_school_id'] = 'This School ID is already registered.';
        } elseif ($row['email'] === $email) {
            $_SESSION['error_email'] = 'This email is already registered.';
        } else {
            $_SESSION['error_username'] = 'This username is already taken.';
        }
        $hasError = true;
    }
}

if ($hasError) {
    header('Location: ' . BASE_URL . '/register.php');
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
    INSERT INTO students (school_id, full_name, course, year_level, email, contact_number, username, password)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([$school_id, $full_name, $course, $year_level, $email, $contact_number, $username, $hashedPassword]);

unset(
    $_SESSION['old_school_id'], $_SESSION['old_full_name'], $_SESSION['old_course'],
    $_SESSION['old_year_level'], $_SESSION['old_email'], $_SESSION['old_contact_number'],
    $_SESSION['old_username']
);

$_SESSION['success'] = 'Account created successfully. You can now log in.';
header('Location: ' . BASE_URL . '/login.php');
exit;
