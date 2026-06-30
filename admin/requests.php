<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin_only.php';
require_once __DIR__ . '/../includes/functions.php';

$search = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$allStatuses = [
    'pending_approval', 'approved', 'payment_verification', 'processing',
    'ready_for_release', 'out_for_delivery', 'completed', 'rejected',
];

$where = [];
$params = [];

if ($search !== '') {
    $where[] = "(r.request_number LIKE ? OR s.full_name LIKE ? OR dt.name LIKE ?)";
    $likeTerm = '%' . $search . '%';
    $params[] = $likeTerm;
    $params[] = $likeTerm;
    $params[] = $likeTerm;
}

if ($statusFilter !== '' && in_array($statusFilter, $allStatuses, true)) {
    $where[] = "r.status = ?";
    $params[] = $statusFilter;
}

$sql = "
    SELECT r.request_id, r.request_number, r.status, r.date_requested,
           s.full_name AS student_name, dt.name AS document_name
    FROM requests r
    JOIN students s ON r.student_id = s.student_id
    JOIN document_types dt ON r.document_type_id = dt.document_type_id
";
if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY r.date_requested DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$requests = $stmt->fetchAll();

$pageTitle = 'Request Management';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navigation.php';
?>

<div class="page page-lg stack">

    <div>
        <h1 class="page-title">Request Management</h1>
        <p class="page-subtitle">View, search, and filter document requests.</p>
    </div>

    <form action="requests.php" method="GET" class="filter-form">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
            placeholder="Search by request #, student name, or document"
            class="text-input field-grow">

        <select name="status" class="select-input">
            <option value="">All Statuses</option>
            <?php foreach ($allStatuses as $s): ?>
                <option value="<?= $s ?>" <?= ($statusFilter === $s) ? 'selected' : '' ?>>
                    <?= formatStatus($s) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit"
            class="btn btn-primary">
            Filter
        </button>
        <?php if ($search !== '' || $statusFilter !== ''): ?>
            <a href="requests.php"
               class="btn btn-secondary">
                Clear
            </a>
        <?php endif; ?>
    </form>

    <div class="card">
        <?php if (empty($requests)): ?>
            <p class="card-empty-table">No requests found.</p>
        <?php else: ?>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Request #</th>
                            <th>Student</th>
                            <th>Document Type</th>
                            <th>Date Requested</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $r): ?>
                            <tr>
                                <td class="cell-primary"><?= htmlspecialchars($r['request_number']) ?></td>
                                <td class="cell-secondary"><?= htmlspecialchars($r['student_name']) ?></td>
                                <td class="cell-muted"><?= htmlspecialchars($r['document_name']) ?></td>
                                <td class="cell-muted">
                                    <?= date('M j, Y', strtotime($r['date_requested'])) ?>
                                </td>
                                <td>
                                    <span class="badge <?= statusBadgeClass($r['status']) ?>">
                                        <?= formatStatus($r['status']) ?>
                                    </span>
                                </td>
                                <td class="cell-actions">
                                    <a href="requests/view.php?id=<?= $r['request_id'] ?>"
                                       class="row-link">
                                        View
                                    </a>
                                    <button onclick="openDeleteModal(<?= $r['request_id'] ?>, '<?= htmlspecialchars($r['request_number'], ENT_QUOTES) ?>')"
                                        class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<div id="deleteModal" onclick="closeDeleteModal()"
    class="hidden modal-overlay">
    <div onclick="event.stopPropagation()" class="modal-box">
        <h2 class="modal-title">Delete Request</h2>
        <p class="modal-body">Are you sure you want to delete request <strong id="requestNumber"></strong>? This cannot be undone.</p>
        <div class="modal-actions">
            <button onclick="closeDeleteModal()" class="btn btn-secondary">
                Cancel
            </button>
            <form id="deleteForm" action="<?= BASE_URL ?>/actions/requests/delete.php" method="POST">
                <input type="hidden" name="request_id" id="deleteRequestId">
                <button type="submit" class="btn btn-danger">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>


<script>
function openDeleteModal(id, requestNumber) {
    document.getElementById('requestNumber').textContent = requestNumber;
    document.getElementById('deleteRequestId').value = id;
    document.getElementById('deleteModal').classList.remove('hidden');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
