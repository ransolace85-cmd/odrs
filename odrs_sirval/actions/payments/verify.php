<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_only.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/admin/payments.php');
    exit;
}

$requestId    = $_POST['request_id'] ?? '';
$action       = $_POST['action'] ?? '';
$adminRemarks = trim($_POST['admin_remarks'] ?? '');

$stmt = $pdo->prepare("SELECT payment_id FROM payments WHERE request_id = ?");
$stmt->execute([$requestId]);
$record = $stmt->fetch();

if (!$record) {
    $_SESSION['error'] = 'Payment record not found.';
    header('Location: ' . BASE_URL . '/admin/payments.php');
    exit;
}

if (!in_array($action, ['approve', 'reject'], true)) {
    $_SESSION['error'] = 'Invalid action.';
    header('Location: ' . BASE_URL . '/admin/payments/view.php?id=' . $requestId);
    exit;
}

if ($action === 'reject' && $adminRemarks === '') {
    $_SESSION['error'] = 'Please provide a reason for rejecting this payment.';
    header('Location: ' . BASE_URL . '/admin/payments/view.php?id=' . $requestId);
    exit;
}

$newStatus = ($action === 'approve') ? 'approved' : 'rejected';
$adminRemarks = ($adminRemarks !== '') ? $adminRemarks : null;

$stmt = $pdo->prepare("
    UPDATE payments
    SET status = ?, admin_remarks = ?, verified_at = NOW()
    WHERE request_id = ?
");
$stmt->execute([$newStatus, $adminRemarks, $requestId]);

$_SESSION['success'] = 'Payment ' . ($action === 'approve' ? 'approved' : 'rejected') . ' successfully.';
header('Location: ' . BASE_URL . '/admin/payments/view.php?id=' . $requestId);
exit;
