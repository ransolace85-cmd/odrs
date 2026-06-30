<?php
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_once __DIR__ . '/../../../includes/functions.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$studentId = $_SESSION['user_id'];
$statusFilter = $_GET['status'] ?? '';

$allStatuses = [
    'pending_approval', 'approved', 'payment_verification', 'processing',
    'ready_for_release', 'out_for_delivery', 'completed', 'rejected',
];

$sql = "
    SELECT r.request_id, r.request_number, r.status, r.date_requested,
           r.delivery_method, r.admin_remarks, r.tentative_release_date, r.tentative_release_time,
           dt.name AS document_name, dt.fee,
           r.quantity, p.status AS payment_status, p.proof_image_path
    FROM requests r
    JOIN document_types dt ON r.document_type_id = dt.document_type_id
    LEFT JOIN payments p ON p.request_id = r.request_id
    WHERE r.student_id = ?
";
$params = [$studentId];

if ($statusFilter !== '' && in_array($statusFilter, $allStatuses, true)) {
    $sql .= " AND r.status = ?";
    $params[] = $statusFilter;
}

$sql .= " ORDER BY r.date_requested DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$requests = $stmt->fetchAll();

$success = $_SESSION['success'] ?? null;
$error   = $_SESSION['error']   ?? null;
unset($_SESSION['success'], $_SESSION['error']);

$pageTitle = 'My Requests';
require_once __DIR__ . '/../../../includes/header.php';
require_once __DIR__ . '/../../../includes/navigation.php';
?>

<div class="page page-lg stack">

    <div>
        <h1 class="page-title">My Requests</h1>
        <p class="page-subtitle">Track the status of all your document requests.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form action="track.php" method="GET" class="filter-form">
        <select name="status" class="select-input" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <?php foreach ($allStatuses as $s): ?>
                <option value="<?= $s ?>" <?= ($statusFilter === $s) ? 'selected' : '' ?>>
                    <?= formatStatus($s) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if ($statusFilter !== ''): ?>
            <a href="track.php" class="btn btn-secondary">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (empty($requests)): ?>
        <div class="card">
            <p class="card-empty">
                No requests found.
                <a href="<?= BASE_URL ?>/student/instructions.php" style="color:var(--maroon-600);">Submit a new request</a>.
            </p>
        </div>
    <?php else: ?>
        <div class="stack">
            <?php foreach ($requests as $r): ?>
                <div class="card card-padded">
                    <div class="header-row" style="margin-bottom:0.75rem;">
                        <div>
                            <p style="font-weight:600;color:var(--stone-900);margin:0 0 0.125rem 0;"><?= htmlspecialchars($r['request_number']) ?></p>
                            <p style="color:var(--stone-500);font-size:0.875rem;margin:0;"><?= htmlspecialchars($r['document_name']) ?> &times; <?= (int)$r['quantity'] ?> &nbsp;&middot;&nbsp; &#8369;<?= number_format($r['fee'] * $r['quantity'], 2) ?></p>
                        </div>
                        <span class="badge <?= statusBadgeClass($r['status']) ?>"><?= formatStatus($r['status']) ?></span>
                    </div>

                    <div class="detail-grid" style="font-size:0.8125rem;">
                        <div>
                            <p class="detail-label">Date Submitted</p>
                            <p class="detail-value"><?= date('M j, Y g:i A', strtotime($r['date_requested'])) ?></p>
                        </div>
                        <div>
                            <p class="detail-label">Delivery Method</p>
                            <p class="detail-value"><?= $r['delivery_method'] === 'delivery' ? 'Delivery' : 'Pick-Up' ?></p>
                        </div>
                        <?php if ($r['tentative_release_date']): ?>
                        <div>
                            <p class="detail-label">Tentative Release</p>
                            <p class="detail-value">
                                <?= date('M j, Y', strtotime($r['tentative_release_date'])) ?>
                                <?= $r['tentative_release_time'] ? ' at ' . date('g:i A', strtotime($r['tentative_release_time'])) : '' ?>
                            </p>
                        </div>
                        <?php endif; ?>
                        <div>
                            <p class="detail-label">Payment</p>
                            <p class="detail-value">
                                <?php if ($r['payment_status'] === 'approved'): ?>
                                    <span class="badge badge-completed">Verified</span>
                                <?php elseif ($r['payment_status'] === 'pending_verification' && $r['proof_image_path']): ?>
                                    <span class="badge badge-payment_verification">Under Review</span>
                                <?php elseif ($r['status'] === 'approved'): ?>
                                    <a href="<?= BASE_URL ?>/student/payment.php" class="badge badge-pending_approval" style="text-decoration:none;">Upload Payment</a>
                                <?php else: ?>
                                    <span class="badge badge-awaiting">—</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>

                    <?php if ($r['admin_remarks']): ?>
                        <div style="margin-top:0.75rem;padding:0.5rem 0.75rem;background:var(--stone-50);border-radius:var(--radius-md);border:1px solid var(--stone-200);font-size:0.8125rem;color:var(--stone-600);">
                            <strong>Admin note:</strong> <?= htmlspecialchars($r['admin_remarks']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div>
        <a href="<?= BASE_URL ?>/student/instructions.php" class="btn btn-primary">+ New Request</a>
    </div>

</div>

<?php require_once __DIR__ . '/../../../includes/footer.php'; ?>
