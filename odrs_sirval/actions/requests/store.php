<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/student/requests/new.php');
    exit;
}

if ($_SESSION['role'] !== 'student') {
    http_response_code(403);
    die('Only students can submit document requests.');
}

$studentId              = $_SESSION['user_id'];
$documentTypeId         = $_POST['document_type_id'] ?? '';
$quantity               = $_POST['quantity'] ?? '';
$purpose                = trim($_POST['purpose'] ?? '');
$deliveryMethod         = $_POST['delivery_method'] ?? '';
$courier                = trim($_POST['courier'] ?? '');
$deliveryAddress        = trim($_POST['delivery_address'] ?? '');
$deliveryContactNumber  = trim($_POST['delivery_contact_number'] ?? '');
$remarks                = trim($_POST['remarks'] ?? '');

$_SESSION['old_document_type_id']        = $documentTypeId;
$_SESSION['old_quantity']                = $quantity;
$_SESSION['old_purpose']                 = $purpose;
$_SESSION['old_delivery_method']         = $deliveryMethod;
$_SESSION['old_courier']                 = $courier;
$_SESSION['old_delivery_address']        = $deliveryAddress;
$_SESSION['old_delivery_contact_number'] = $deliveryContactNumber;
$_SESSION['old_remarks']                 = $remarks;

$hasError = false;

$documentType = null;
if ($documentTypeId !== '') {
    $stmt = $pdo->prepare("SELECT * FROM document_types WHERE document_type_id = ?");
    $stmt->execute([$documentTypeId]);
    $documentType = $stmt->fetch();
}
if (!$documentType) {
    $_SESSION['error_document_type_id'] = 'Please select a document type.';
    $hasError = true;
}

if (!ctype_digit((string) $quantity) || (int) $quantity < 1) {
    $_SESSION['error_quantity'] = 'Quantity must be at least 1.';
    $hasError = true;
}

if ($purpose === '') {
    $_SESSION['error_purpose'] = 'Please enter the purpose of your request.';
    $hasError = true;
}

if (!in_array($deliveryMethod, ['pickup', 'delivery'], true)) {
    $_SESSION['error_delivery_method'] = 'Please choose a delivery method.';
    $hasError = true;
}

if ($deliveryMethod === 'delivery') {
    if ($courier === '' || $deliveryAddress === '' || $deliveryContactNumber === '') {
        $_SESSION['error_delivery_details'] = 'Please fill out courier, complete address, and contact number.';
        $hasError = true;
    }
} else {
    $courier = null;
    $deliveryAddress = null;
    $deliveryContactNumber = null;
}

if ($hasError) {
    header('Location: ' . BASE_URL . '/student/requests/new.php');
    exit;
}

$quantity = (int) $quantity;

$tempRequestNumber = 'TEMP-' . uniqid();

$stmt = $pdo->prepare("
    INSERT INTO requests (
        request_number, student_id, document_type_id, quantity, purpose,
        delivery_method, delivery_address, delivery_contact_number, courier, remarks
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([
    $tempRequestNumber, $studentId, $documentType['document_type_id'], $quantity, $purpose,
    $deliveryMethod, $deliveryAddress, $deliveryContactNumber, $courier, $remarks
]);

$requestId = $pdo->lastInsertId();
$requestNumber = 'REQ-' . date('Y') . '-' . str_pad($requestId, 5, '0', STR_PAD_LEFT);

$stmt = $pdo->prepare("UPDATE requests SET request_number = ? WHERE request_id = ?");
$stmt->execute([$requestNumber, $requestId]);

$amount = $documentType['fee'] * $quantity;
$stmt = $pdo->prepare("INSERT INTO payments (request_id, amount) VALUES (?, ?)");
$stmt->execute([$requestId, $amount]);

unset(
    $_SESSION['old_document_type_id'], $_SESSION['old_quantity'], $_SESSION['old_purpose'],
    $_SESSION['old_delivery_method'], $_SESSION['old_courier'], $_SESSION['old_delivery_address'],
    $_SESSION['old_delivery_contact_number'], $_SESSION['old_remarks']
);

$_SESSION['success'] = "Your request ($requestNumber) has been submitted and is pending approval.";
header('Location: ' . BASE_URL . '/student/dashboard.php');
exit;
