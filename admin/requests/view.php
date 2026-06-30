<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_only.php';
require_once __DIR__ . '/../../includes/functions.php';

$requestId = $_GET['id'] ?? '';

$stmt = $pdo->prepare("
    SELECT r.*, s.full_name AS student_name, s.school_id, dt.name AS document_name
    FROM requests r
    JOIN students s ON r.student_id = s.student_id
    JOIN document_types dt ON r.document_type_id = dt.document_type_id
    WHERE r.request_id = ?
");
$stmt->execute([$requestId]);
$request = $stmt->fetch();

if (!$request) {
    $_SESSION['error'] = 'Request not found.';
    header('Location: ' . BASE_URL . '/admin/requests.php');
    exit;
}

$allStatuses = [
    'pending_approval', 'approved', 'payment_verification', 'processing',
    'ready_for_release', 'out_for_delivery', 'completed', 'rejected',
];

$pageTitle = 'Request Details';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navigation.php';
?>

<div class="page page-sm stack">

    <div class="header-row">
        <div>
            <h1 class="page-title"><?= htmlspecialchars($request['request_number']) ?></h1>
            <p class="page-subtitle"><?= htmlspecialchars($request['document_name']) ?></p>
        </div>
        <span class="badge <?= statusBadgeClass($request['status']) ?>">
            <?= formatStatus($request['status']) ?>
        </span>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error">
        <?= $_SESSION['error'] ?>
    </div>
    <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?= $_SESSION['success'] ?>
    </div>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="card card-padded">
        <h2 class="card-title">Request Details</h2>
        <div class="detail-grid">
            <div>
                <p class="detail-label">Student</p>
                <p class="detail-value"><?= htmlspecialchars($request['student_name']) ?> (<?= htmlspecialchars($request['school_id']) ?>)</p>
            </div>
            <div>
                <p class="detail-label">Quantity</p>
                <p class="detail-value"><?= (int) $request['quantity'] ?></p>
            </div>
            <div>
                <p class="detail-label">Purpose</p>
                <p class="detail-value"><?= htmlspecialchars($request['purpose']) ?></p>
            </div>
            <div>
                <p class="detail-label">Date Requested</p>
                <p class="detail-value"><?= date('M j, Y g:i A', strtotime($request['date_requested'])) ?></p>
            </div>
            <div>
                <p class="detail-label">Delivery Method</p>
                <p class="detail-value">
                    <?= $request['delivery_method'] === 'delivery' ? 'Delivery (' . htmlspecialchars($request['courier']) . ')' : 'Pick-Up' ?>
                </p>
            </div>
            <?php if ($request['delivery_method'] === 'delivery'): ?>
                <div>
                    <p class="detail-label">Delivery Contact</p>
                    <p class="detail-value"><?= htmlspecialchars($request['delivery_contact_number']) ?></p>
                </div>
                <div class="detail-col-span-2">
                    <p class="detail-label">Delivery Address</p>
                    <p class="detail-value"><?= htmlspecialchars($request['delivery_address']) ?></p>
                </div>
            <?php endif; ?>
            <div class="detail-col-span-2">
                <p class="detail-label">Student Remarks</p>
                <p class="detail-value"><?= $request['remarks'] ? htmlspecialchars($request['remarks']) : '<span class="detail-value-muted">None</span>' ?></p>
            </div>
        </div>
    </div>

    <div class="card card-padded">
        <h2 class="card-title">Update Request</h2>

        <form action="../../actions/requests/update_status.php" method="POST" class="form-stack">
            <input type="hidden" name="request_id" value="<?= $request['request_id'] ?>">

            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" required
                    class="select-input">
                    <?php foreach ($allStatuses as $s): ?>
                        <option value="<?= $s ?>" <?= ($request['status'] === $s) ? 'selected' : '' ?>>
                            <?= formatStatus($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Tentative Release Date</label>
                    <input type="date" name="tentative_release_date"
                        value="<?= htmlspecialchars($request['tentative_release_date'] ?? '') ?>"
                        class="text-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Tentative Release Time</label>
                    <input type="time" name="tentative_release_time"
                        value="<?= htmlspecialchars(substr($request['tentative_release_time'] ?? '', 0, 5)) ?>"
                        class="text-input">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Admin Remarks</label>
                <textarea name="admin_remarks" rows="3" placeholder="Shown to the student on their tracking page"
                    class="textarea-input"><?= htmlspecialchars($request['admin_remarks'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit"
                    class="btn btn-primary">
                    Save Update
                </button>
                <a href="../requests.php" class="text-link">
                    Back to List
                </a>
            </div>
        </form>
    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
