<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_only.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/admin/requests.php');
    exit;
}

$requestId             = $_POST['request_id'] ?? '';
$status                = $_POST['status'] ?? '';
$tentativeReleaseDate   = trim($_POST['tentative_release_date'] ?? '');
$tentativeReleaseTime   = trim($_POST['tentative_release_time'] ?? '');
$adminRemarks           = trim($_POST['admin_remarks'] ?? '');

$allowedStatuses = [
    'pending_approval', 'approved', 'payment_verification', 'processing',
    'ready_for_release', 'out_for_delivery', 'completed', 'rejected',
];

$stmt = $pdo->prepare("SELECT request_number FROM requests WHERE request_id = ?");
$stmt->execute([$requestId]);
$request = $stmt->fetch();

if (!$request) {
    $_SESSION['error'] = 'Request not found.';
    header('Location: ' . BASE_URL . '/admin/requests.php');
    exit;
}

if (!in_array($status, $allowedStatuses, true)) {
    $_SESSION['error'] = 'Invalid status selected.';
    header('Location: ' . BASE_URL . '/admin/requests/view.php?id=' . $requestId);
    exit;
}

$tentativeReleaseDate = ($tentativeReleaseDate !== '') ? $tentativeReleaseDate : null;
$tentativeReleaseTime = ($tentativeReleaseTime !== '') ? $tentativeReleaseTime : null;
$adminRemarks         = ($adminRemarks !== '') ? $adminRemarks : null;

$stmt = $pdo->prepare("
    UPDATE requests
    SET status = ?, admin_remarks = ?, tentative_release_date = ?, tentative_release_time = ?
    WHERE request_id = ?
");
$stmt->execute([$status, $adminRemarks, $tentativeReleaseDate, $tentativeReleaseTime, $requestId]);

$_SESSION['success'] = 'Request updated successfully.';
header('Location: ' . BASE_URL . '/admin/requests/view.php?id=' . $requestId);
exit;
