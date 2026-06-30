<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_only.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/admin/requests.php');
    exit;
}

$requestId = $_POST['request_id'] ?? '';

$stmt = $pdo->prepare("SELECT request_number FROM requests WHERE request_id = ?");
$stmt->execute([$requestId]);
$request = $stmt->fetch();

if (!$request) {
    $_SESSION['error'] = 'Request not found.';
    header('Location: ' . BASE_URL . '/admin/requests.php');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM payments WHERE request_id = ?");
$stmt->execute([$requestId]);

$stmt = $pdo->prepare("DELETE FROM requests WHERE request_id = ?");
$stmt->execute([$requestId]);

$_SESSION['success'] = 'Request ' . $request['request_number'] . ' has been deleted.';
header('Location: ' . BASE_URL . '/admin/requests.php');
exit;
