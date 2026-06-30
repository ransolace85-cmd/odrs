<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin_only.php';
require_once __DIR__ . '/../includes/functions.php';

$totalStudents = $pdo->query("SELECT COUNT(*) AS total FROM students")->fetch()['total'];
$totalRequests = $pdo->query("SELECT COUNT(*) AS total FROM requests")->fetch()['total'];

$pendingRequests = $pdo->query("
    SELECT COUNT(*) AS total FROM requests WHERE status = 'pending_approval'
")->fetch()['total'];

$approvedRequests = $pdo->query("
    SELECT COUNT(*) AS total FROM requests
    WHERE status IN ('approved', 'payment_verification', 'processing', 'ready_for_release', 'out_for_delivery')
")->fetch()['total'];

$completedRequests = $pdo->query("
    SELECT COUNT(*) AS total FROM requests WHERE status = 'completed'
")->fetch()['total'];

$stmt = $pdo->query("
    SELECT r.request_number, r.status, r.date_requested, s.full_name, dt.name AS document_name
    FROM requests r
    JOIN students s ON r.student_id = s.student_id
    JOIN document_types dt ON r.document_type_id = dt.document_type_id
    ORDER BY r.date_requested DESC
    LIMIT 8
");
$recentRequests = $stmt->fetchAll();

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navigation.php';
?>

<div class="page page-md">

    <h1 class="page-title">
        Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?>
    </h1>
    <p class="page-subtitle">System-wide overview.</p>

    <div class="stats-grid">
        <div class="stat-card">
            <p class="stat-label">Total Students</p>
            <p class="stat-value"><?= $totalStudents ?></p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Total Requests</p>
            <p class="stat-value"><?= $totalRequests ?></p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Pending</p>
            <p class="stat-value"><?= $pendingRequests ?></p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Approved</p>
            <p class="stat-value"><?= $approvedRequests ?></p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Completed</p>
            <p class="stat-value"><?= $completedRequests ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-header-title">Recent Requests</h2>
        </div>

        <?php if (empty($recentRequests)): ?>
            <p class="card-empty">No requests yet.</p>
        <?php else: ?>
            <ul class="simple-list">
                <?php foreach ($recentRequests as $req): ?>
                    <li class="list-row">
                        <span class="list-row-main">
                            <?= htmlspecialchars($req['full_name']) ?>
                            <span class="list-row-dot">&middot;</span>
                            <?= htmlspecialchars($req['document_name']) ?>
                            <span class="badge badge-ml <?= statusBadgeClass($req['status']) ?>">
                                <?= formatStatus($req['status']) ?>
                            </span>
                        </span>
                        <span class="list-row-time">
                            <?= date('M j, Y g:i A', strtotime($req['date_requested'])) ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
