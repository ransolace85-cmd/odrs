<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$studentId = $_SESSION['user_id'];

// All requests that need payment (status = 'approved' and payment not yet verified)
$stmt = $pdo->prepare("
    SELECT r.request_id, r.request_number, r.status AS request_status,
           dt.name AS document_name, dt.fee, r.quantity,
           p.payment_id, p.amount, p.status AS payment_status,
           p.proof_image_path, p.admin_remarks AS payment_remarks, p.uploaded_at
    FROM requests r
    JOIN document_types dt ON r.document_type_id = dt.document_type_id
    JOIN payments p ON p.request_id = r.request_id
    WHERE r.student_id = ?
      AND r.status NOT IN ('pending_approval', 'rejected')
    ORDER BY r.date_requested DESC
");
$stmt->execute([$studentId]);
$paymentRequests = $stmt->fetchAll();

$success = $_SESSION['success'] ?? null;
$error   = $_SESSION['error']   ?? null;
unset($_SESSION['success'], $_SESSION['error']);

$pageTitle = 'My Payments';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navigation.php';
?>

<div class="page page-md stack">

    <div>
        <h1 class="page-title">My Payments</h1>
        <p class="page-subtitle">Upload your proof of payment for approved requests.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if (empty($paymentRequests)): ?>
        <div class="card">
            <p class="card-empty">No requests requiring payment yet. Once an admin approves your request, it will appear here.</p>
        </div>
    <?php else: ?>
        <?php foreach ($paymentRequests as $p): ?>
            <div class="card card-padded">
                <div class="header-row" style="margin-bottom:1rem;">
                    <div>
                        <p style="font-weight:600;color:var(--stone-900);margin:0 0 0.125rem 0;"><?= htmlspecialchars($p['request_number']) ?></p>
                        <p style="color:var(--stone-500);font-size:0.875rem;margin:0;"><?= htmlspecialchars($p['document_name']) ?> &times; <?= (int)$p['quantity'] ?></p>
                    </div>
                    <?php
                    $badgeClass = 'badge-awaiting';
                    $badgeText  = 'Awaiting Payment';
                    if ($p['payment_status'] === 'approved') {
                        $badgeClass = 'badge-completed';
                        $badgeText  = 'Payment Verified';
                    } elseif ($p['payment_status'] === 'pending_verification' && $p['proof_image_path']) {
                        $badgeClass = 'badge-payment_verification';
                        $badgeText  = 'Under Review';
                    } elseif ($p['payment_status'] === 'rejected') {
                        $badgeClass = 'badge-rejected';
                        $badgeText  = 'Payment Rejected';
                    }
                    ?>
                    <span class="badge <?= $badgeClass ?>"><?= $badgeText ?></span>
                </div>

                <div class="detail-grid detail-grid-tight">
                    <div>
                        <p class="detail-label">Amount Due</p>
                        <p class="detail-value" style="font-size:1.125rem;font-weight:600;color:var(--maroon-700);">&#8369;<?= number_format($p['amount'], 2) ?></p>
                    </div>
                    <div>
                        <p class="detail-label">Request Status</p>
                        <p class="detail-value"><span class="badge <?= statusBadgeClass($p['request_status']) ?>"><?= formatStatus($p['request_status']) ?></span></p>
                    </div>
                    <?php if ($p['uploaded_at']): ?>
                    <div>
                        <p class="detail-label">Payment Uploaded</p>
                        <p class="detail-value"><?= date('M j, Y g:i A', strtotime($p['uploaded_at'])) ?></p>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if ($p['payment_remarks']): ?>
                    <div style="margin:0.75rem 0;padding:0.5rem 0.75rem;background:var(--red-100);border-radius:var(--radius-md);font-size:0.8125rem;color:var(--red-700);">
                        <strong>Admin note:</strong> <?= htmlspecialchars($p['payment_remarks']) ?>
                    </div>
                <?php endif; ?>

                <?php if ($p['payment_status'] !== 'approved'): ?>
                    <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid var(--stone-100);">
                        <p class="form-label" style="margin-bottom:0.5rem;">
                            <?= ($p['proof_image_path']) ? 'Replace Proof of Payment' : 'Upload Proof of Payment' ?>
                        </p>
                        <form method="POST" action="<?= BASE_URL ?>/actions/payments/upload.php"
                              enctype="multipart/form-data" style="display:flex;gap:0.75rem;align-items:flex-start;flex-wrap:wrap;">
                            <input type="hidden" name="request_id" value="<?= $p['request_id'] ?>">
                            <input type="file" name="proof_image" accept="image/jpeg,image/png"
                                   class="text-input" style="flex:1 1 200px;" required>
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </form>
                        <p style="margin:0.375rem 0 0;font-size:0.75rem;color:var(--stone-400);">Accepted: JPG, JPEG, PNG. Max 5MB.</p>
                    </div>
                <?php else: ?>
                    <?php if ($p['proof_image_path']): ?>
                        <div style="margin-top:0.75rem;">
                            <p class="detail-label">Your Receipt</p>
                            <a href="<?= BASE_URL ?>/uploads/payments/<?= htmlspecialchars($p['proof_image_path']) ?>" target="_blank">
                                <img src="<?= BASE_URL ?>/uploads/payments/<?= htmlspecialchars($p['proof_image_path']) ?>"
                                     alt="Proof of payment" class="proof-image">
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
