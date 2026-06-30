<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin_only.php';
$search = trim($_GET['q'] ?? '');

if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT * FROM students
        WHERE full_name LIKE ? OR school_id LIKE ? OR email LIKE ? OR username LIKE ?
        ORDER BY full_name ASC
    ");
    $likeTerm = '%' . $search . '%';
    $stmt->execute([$likeTerm, $likeTerm, $likeTerm, $likeTerm]);
} else {
    $stmt = $pdo->query("SELECT * FROM students ORDER BY full_name ASC");
}
$students = $stmt->fetchAll();

$pageTitle = 'Student Management';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navigation.php';
?>

<div class="page page-md stack">

    <div>
        <h1 class="page-title">Student Management</h1>
        <p class="page-subtitle">View, search, and edit student records.</p>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?= $_SESSION['success'] ?>
    </div>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

        <form action="students.php" method="GET" class="filter-form">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
            placeholder="Search by name, school ID, email, or username"
            class="text-input field-grow">
        <button type="submit"
            class="btn btn-primary">
            Search
        </button>
        <?php if ($search !== ''): ?>
            <a href="students.php"
               class="btn btn-secondary">
                Clear
            </a>
        <?php endif; ?>
    </form>

        <div class="card">
        <?php if (empty($students)): ?>
            <p class="card-empty-table">No students found.</p>
        <?php else: ?>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>School ID</th>
                            <th>Full Name</th>
                            <th>Course</th>
                            <th>Year Level</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $s): ?>
                            <tr>
                                <td class="cell-primary"><?= htmlspecialchars($s['school_id']) ?></td>
                                <td class="cell-secondary"><?= htmlspecialchars($s['full_name']) ?></td>
                                <td class="cell-muted"><?= htmlspecialchars($s['course']) ?></td>
                                <td class="cell-muted"><?= htmlspecialchars($s['year_level']) ?></td>
                                <td class="cell-muted"><?= htmlspecialchars($s['email']) ?></td>
                                <td class="cell-muted"><?= htmlspecialchars($s['username']) ?></td>
                                <td class="cell-actions">
                                    <a href="students/edit.php?id=<?= $s['student_id'] ?>"
                                       class="row-link">
                                        Edit
                                    </a>
                                    <button onclick="openDeleteModal(<?= $s['student_id'] ?>, '<?= htmlspecialchars($s['full_name'], ENT_QUOTES) ?>')"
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
        <h2 class="modal-title">Delete Student</h2>
        <p class="modal-body">Are you sure you want to delete <strong id="studentName"></strong>? This will also delete all their requests and payment records.</p>
        <div class="modal-actions">
            <button onclick="closeDeleteModal()" class="btn btn-secondary">
                Cancel
            </button>
            <form id="deleteForm" action="<?= BASE_URL ?>/actions/students/delete.php" method="POST">
                <input type="hidden" name="student_id" id="deleteStudentId">
                <button type="submit" class="btn btn-danger">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>


<script>
function openDeleteModal(id, studentName) {
    document.getElementById('studentName').textContent = studentName;
    document.getElementById('deleteStudentId').value = id;
    document.getElementById('deleteModal').classList.remove('hidden');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
