<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$studentId = $_SESSION['user_id'];

$totalRequests = $pdo->prepare("SELECT COUNT(*) AS total FROM requests WHERE student_id = ?");
$totalRequests->execute([$studentId]);
$totalRequests = $totalRequests->fetch()['total'];

$pendingRequests = $pdo->prepare("SELECT COUNT(*) AS total FROM requests WHERE student_id = ? AND status = 'pending_approval'");
$pendingRequests->execute([$studentId]);
$pendingRequests = $pendingRequests->fetch()['total'];

$completedRequests = $pdo->prepare("SELECT COUNT(*) AS total FROM requests WHERE student_id = ? AND status = 'completed'");
$completedRequests->execute([$studentId]);
$completedRequests = $completedRequests->fetch()['total'];

$awaitingPayment = $pdo->prepare("
    SELECT COUNT(*) AS total FROM requests r
    JOIN payments p ON p.request_id = r.request_id
    WHERE r.student_id = ? AND r.status = 'approved' AND p.status != 'approved'
");
$awaitingPayment->execute([$studentId]);
$awaitingPayment = $awaitingPayment->fetch()['total'];

$stmt = $pdo->prepare("
    SELECT r.request_id, r.request_number, r.status, r.date_requested,
           dt.name AS document_name, r.admin_remarks
    FROM requests r
    JOIN document_types dt ON r.document_type_id = dt.document_type_id
    WHERE r.student_id = ?
    ORDER BY r.date_requested DESC
    LIMIT 5
");
$stmt->execute([$studentId]);
$recentRequests = $stmt->fetchAll();

$success = $_SESSION['success'] ?? null;
$error   = $_SESSION['error']   ?? null;
unset($_SESSION['success'], $_SESSION['error']);

$pageTitle = 'My Dashboard';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navigation.php';
?>

<div class="page page-md stack">

    <div>
        <h1 class="page-title">Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?></h1>
        <p class="page-subtitle">Here's an overview of your document requests.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <p class="stat-label">Total Requests</p>
            <p class="stat-value"><?= $totalRequests ?></p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Pending</p>
            <p class="stat-value"><?= $pendingRequests ?></p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Awaiting Payment</p>
            <p class="stat-value"><?= $awaitingPayment ?></p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Completed</p>
            <p class="stat-value"><?= $completedRequests ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;">
            <h2 class="card-header-title">Recent Requests</h2>
            <a href="<?= BASE_URL ?>/student/requests/track.php" class="text-link">View All</a>
        </div>

        <?php if (empty($recentRequests)): ?>
            <p class="card-empty">No requests yet. <a href="<?= BASE_URL ?>/student/instructions.php" style="color:var(--maroon-600);">Submit your first request</a>.</p>
        <?php else: ?>
            <ul class="simple-list">
                <?php foreach ($recentRequests as $req): ?>
                    <li class="list-row">
                        <span class="list-row-main">
                            <?= htmlspecialchars($req['document_name']) ?>
                            <span class="badge badge-ml <?= statusBadgeClass($req['status']) ?>">
                                <?= formatStatus($req['status']) ?>
                            </span>
                            <?php if ($req['status'] === 'approved'): ?>
                                <a href="<?= BASE_URL ?>/student/payment.php" class="badge badge-ml badge-pending_approval" style="text-decoration:none;">Upload Payment</a>
                            <?php endif; ?>
                        </span>
                        <span class="list-row-time"><?= date('M j, Y', strtotime($req['date_requested'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/student/instructions.php" class="btn btn-primary">+ New Request</a>
        <a href="<?= BASE_URL ?>/student/requests/track.php" class="btn btn-secondary">Track Requests</a>
        <?php if ($awaitingPayment > 0): ?>
            <a href="<?= BASE_URL ?>/student/payment.php" class="btn btn-success">Upload Payment (<?= $awaitingPayment ?>)</a>
        <?php endif; ?>
    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
