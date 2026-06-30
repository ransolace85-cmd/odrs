<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_only.php';
require_once __DIR__ . '/../../includes/functions.php';

$requestId = $_GET['id'] ?? '';

$stmt = $pdo->prepare("
    SELECT p.*, r.request_number, r.status AS request_status,
           s.full_name AS student_name, dt.name AS document_name
    FROM payments p
    JOIN requests r ON p.request_id = r.request_id
    JOIN students s ON r.student_id = s.student_id
    JOIN document_types dt ON r.document_type_id = dt.document_type_id
    WHERE r.request_id = ?
");
$stmt->execute([$requestId]);
$payment = $stmt->fetch();

if (!$payment) {
    $_SESSION['error'] = 'Payment record not found.';
    header('Location: ' . BASE_URL . '/admin/payments.php');
    exit;
}

$pageTitle = 'Verify Payment';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navigation.php';
?>

<div class="page page-sm stack">

    <div class="header-row">
        <div>
            <h1 class="page-title"><?= htmlspecialchars($payment['request_number']) ?></h1>
            <p class="page-subtitle">
                <?= htmlspecialchars($payment['student_name']) ?> &middot; <?= htmlspecialchars($payment['document_name']) ?>
            </p>
        </div>
        <span class="badge <?= statusBadgeClass($payment['status']) ?>">
            <?= formatStatus($payment['status']) ?>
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
        <h2 class="card-title">Payment Details</h2>
        <div class="detail-grid detail-grid-tight">
            <div>
                <p class="detail-label">Amount Due</p>
                <p class="detail-value">&#8369;<?= number_format($payment['amount'], 2) ?></p>
            </div>
            <div>
                <p class="detail-label">Uploaded</p>
                <p class="detail-value">
                    <?= $payment['uploaded_at'] ? date('M j, Y g:i A', strtotime($payment['uploaded_at'])) : 'Not yet uploaded' ?>
                </p>
            </div>
        </div>

        <?php if ($payment['proof_image_path']): ?>
            <p class="detail-label">Proof of Payment</p>
            <a href="<?= BASE_URL ?>/uploads/payments/<?= htmlspecialchars($payment['proof_image_path']) ?>" target="_blank">
                <img src="<?= BASE_URL ?>/uploads/payments/<?= htmlspecialchars($payment['proof_image_path']) ?>"
                     alt="Proof of payment" class="proof-image">
            </a>
        <?php else: ?>
            <p class="page-subtitle">The student hasn't uploaded proof of payment yet, nothing to verify.</p>
        <?php endif; ?>
    </div>

    <?php if ($payment['proof_image_path']): ?>
        <div class="card card-padded">
            <h2 class="card-title">Verify Payment</h2>

            <form action="../../actions/payments/verify.php" method="POST" class="form-stack">
                <input type="hidden" name="request_id" value="<?= $requestId ?>">

                <div class="form-group">
                    <label class="form-label">Remarks</label>
                    <textarea name="admin_remarks" rows="2" placeholder="Required if rejecting, optional if approving"
                        class="textarea-input"><?= htmlspecialchars($payment['admin_remarks'] ?? '') ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" name="action" value="approve"
                        class="btn btn-success">
                        Approve Payment
                    </button>
                    <button type="submit" name="action" value="reject"
                        class="btn btn-danger-strong">
                        Reject Payment
                    </button>
                    <a href="../payments.php" class="text-link">
                        Back to List
                    </a>
                </div>
            </form>
        </div>
    <?php else: ?>
        <a href="../payments.php" class="text-link">
            Back to List
        </a>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
