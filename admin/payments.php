<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin_only.php';
require_once __DIR__ . '/../includes/functions.php';

$statusFilter = $_GET['status'] ?? 'pending_verification';
$allowedFilters = ['all', 'pending_verification', 'approved', 'rejected'];
if (!in_array($statusFilter, $allowedFilters, true)) {
    $statusFilter = 'pending_verification';
}

$sql = "
    SELECT r.request_id, r.request_number, s.full_name AS student_name,
           dt.name AS document_name, p.amount, p.status AS payment_status,
           p.proof_image_path, p.uploaded_at
    FROM payments p
    JOIN requests r ON p.request_id = r.request_id
    JOIN students s ON r.student_id = s.student_id
    JOIN document_types dt ON r.document_type_id = dt.document_type_id
";

$params = [];
if ($statusFilter !== 'all') {
    $sql .= " WHERE p.status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY p.uploaded_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$payments = $stmt->fetchAll();

$pageTitle = 'Payment Verification';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navigation.php';
?>

<div class="page page-md stack">

    <div>
        <h1 class="page-title">Payment Verification</h1>
        <p class="page-subtitle">Review uploaded proof of payment and approve or reject it.</p>
    </div>

    <form action="payments.php" method="GET" class="filter-form">
        <select name="status" class="select-input">
            <option value="pending_verification" <?= $statusFilter === 'pending_verification' ? 'selected' : '' ?>>Pending Verification</option>
            <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>Approved</option>
            <option value="rejected" <?= $statusFilter === 'rejected' ? 'selected' : '' ?>>Rejected</option>
            <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>All</option>
        </select>
        <button type="submit" class="btn btn-primary">
            Filter
        </button>
    </form>

    <div class="card">
        <?php if (empty($payments)): ?>
            <p class="card-empty-table">No payments found for this filter.</p>
        <?php else: ?>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Request #</th>
                            <th>Student</th>
                            <th>Document</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Uploaded</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $p): ?>
                            <?php
                                $awaitingPayment = ($p['payment_status'] === 'pending_verification' && !$p['proof_image_path']);
                            ?>
                            <tr>
                                <td class="cell-primary"><?= htmlspecialchars($p['request_number']) ?></td>
                                <td class="cell-secondary"><?= htmlspecialchars($p['student_name']) ?></td>
                                <td class="cell-muted"><?= htmlspecialchars($p['document_name']) ?></td>
                                <td class="cell-primary">&#8369;<?= number_format($p['amount'], 2) ?></td>
                                <td>
                                    <?php if ($awaitingPayment): ?>
                                        <span class="badge badge-awaiting">Awaiting Payment</span>
                                    <?php else: ?>
                                        <span class="badge <?= statusBadgeClass($p['payment_status']) ?>">
                                            <?= formatStatus($p['payment_status']) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="cell-muted">
                                    <?= $p['uploaded_at'] ? date('M j, Y g:i A', strtotime($p['uploaded_at'])) : '<span class="cell-faint">-</span>' ?>
                                </td>
                                <td class="cell-actions">
                                    <a href="payments/view.php?id=<?= $p['request_id'] ?>"
                                       class="row-link">
                                        View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
