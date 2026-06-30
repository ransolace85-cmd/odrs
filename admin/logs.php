<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin_only.php';
require_once __DIR__ . '/../includes/functions.php';

$search = trim($_GET['q'] ?? '');

$sql = "
    SELECT r.request_number, r.status, r.date_requested, r.updated_at,
           s.full_name, s.school_id, dt.name AS document_name
    FROM requests r
    JOIN students s ON r.student_id = s.student_id
    JOIN document_types dt ON r.document_type_id = dt.document_type_id
";
$params = [];

if ($search !== '') {
    $sql .= " WHERE s.full_name LIKE ? OR r.request_number LIKE ? OR dt.name LIKE ?";
    $likeTerm = '%' . $search . '%';
    $params = [$likeTerm, $likeTerm, $likeTerm];
}

$sql .= " ORDER BY r.date_requested DESC LIMIT 200";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

$pageTitle = 'Activity Logs';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navigation.php';
?>

<div class="page page-md stack">

    <div>
        <h1 class="page-title">Activity Logs</h1>
        <p class="page-subtitle">A record of all document requests submitted by students (latest 200).</p>
    </div>

    <form action="logs.php" method="GET" class="filter-form">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
            placeholder="Search by student name, request #, or document"
            class="text-input field-grow">
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if ($search !== ''): ?>
            <a href="logs.php" class="btn btn-secondary">Clear</a>
        <?php endif; ?>
    </form>

    <div class="card">
        <?php if (empty($logs)): ?>
            <p class="card-empty-table">No activity found.</p>
        <?php else: ?>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>School ID</th>
                            <th>Document</th>
                            <th>Request #</th>
                            <th>Status</th>
                            <th>Date Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td class="cell-primary"><?= htmlspecialchars($log['full_name']) ?></td>
                                <td class="cell-muted"><?= htmlspecialchars($log['school_id']) ?></td>
                                <td class="cell-muted"><?= htmlspecialchars($log['document_name']) ?></td>
                                <td class="cell-secondary"><?= htmlspecialchars($log['request_number']) ?></td>
                                <td>
                                    <span class="badge <?= statusBadgeClass($log['status']) ?>">
                                        <?= formatStatus($log['status']) ?>
                                    </span>
                                </td>
                                <td class="cell-muted"><?= date('M j, Y g:i A', strtotime($log['date_requested'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
