<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/student/payment.php');
    exit;
}

if ($_SESSION['role'] !== 'student') {
    http_response_code(403);
    die('Only students can upload proof of payment.');
}

$studentId = $_SESSION['user_id'];
$requestId = $_POST['request_id'] ?? '';

$stmt = $pdo->prepare("
    SELECT r.request_number, r.status AS request_status, p.status AS payment_status
    FROM requests r
    JOIN payments p ON p.request_id = r.request_id
    WHERE r.request_id = ? AND r.student_id = ?
");
$stmt->execute([$requestId, $studentId]);
$record = $stmt->fetch();

if (!$record) {
    $_SESSION['error'] = 'Request not found.';
    header('Location: ' . BASE_URL . '/student/payment.php');
    exit;
}

if (in_array($record['request_status'], ['pending_approval', 'rejected'], true)) {
    $_SESSION['error'] = 'You cannot upload payment for this request yet.';
    header('Location: ' . BASE_URL . '/student/payment.php');
    exit;
}

if ($record['payment_status'] === 'approved') {
    $_SESSION['error'] = 'This payment has already been approved.';
    header('Location: ' . BASE_URL . '/student/payment.php');
    exit;
}

if (!isset($_FILES['proof_image']) || $_FILES['proof_image']['error'] === UPLOAD_ERR_NO_FILE) {
    $_SESSION['error'] = 'Please choose an image file to upload.';
    header('Location: ' . BASE_URL . '/student/payment.php');
    exit;
}

$file = $_FILES['proof_image'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['error'] = 'There was a problem uploading your file. Please try again.';
    header('Location: ' . BASE_URL . '/student/payment.php');
    exit;
}

$maxSizeBytes = 5 * 1024 * 1024;
if ($file['size'] > $maxSizeBytes) {
    $_SESSION['error'] = 'File is too large. Maximum size is 5MB.';
    header('Location: ' . BASE_URL . '/student/payment.php');
    exit;
}

$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowedExtensions = ['jpg', 'jpeg', 'png'];
$allowedMimeTypes = ['image/jpeg', 'image/png'];
$actualMimeType = mime_content_type($file['tmp_name']);

if (!in_array($extension, $allowedExtensions, true) || !in_array($actualMimeType, $allowedMimeTypes, true)) {
    $_SESSION['error'] = 'Only JPG, JPEG, or PNG image files are allowed.';
    header('Location: ' . BASE_URL . '/student/payment.php');
    exit;
}

$newFilename = 'payment_' . $requestId . '_' . time() . '.' . $extension;
$destination = UPLOAD_DIR . $newFilename;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    $_SESSION['error'] = 'Failed to save the uploaded file. Please try again.';
    header('Location: ' . BASE_URL . '/student/payment.php');
    exit;
}

$stmt = $pdo->prepare("
    UPDATE payments
    SET proof_image_path = ?, status = 'pending_verification', admin_remarks = NULL,
        uploaded_at = NOW(), verified_at = NULL
    WHERE request_id = ?
");
$stmt->execute([$newFilename, $requestId]);

$_SESSION['success'] = 'Proof of payment uploaded. Please wait for admin verification.';
header('Location: ' . BASE_URL . '/student/payment.php');
exit;
