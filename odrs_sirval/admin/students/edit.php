<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/admin_only.php';

$studentId = $_GET['id'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    die("Student not found");
}

$pageTitle = 'Edit Student';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navigation.php';
?>

<div class="page page-sm stack">

    <div>
        <h1 class="page-title">Edit Student</h1>
        <p class="page-subtitle">Update this student's information.</p>
    </div>

    <div class="card card-padded">
        <form action="../../actions/students/update.php" method="POST" class="form-stack">
            <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">School ID</label>
                    <input type="text" name="school_id"
                        value="<?= htmlspecialchars($_SESSION['old_school_id'] ?? $student['school_id']) ?>"
                        class="text-input">
                    <?php if (isset($_SESSION['error_school_id'])): ?>
                        <span class="field-error"><?= $_SESSION['error_school_id'] ?></span>
                        <?php unset($_SESSION['error_school_id']); ?>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name"
                        value="<?= htmlspecialchars($_SESSION['old_full_name'] ?? $student['full_name']) ?>"
                        class="text-input">
                    <?php if (isset($_SESSION['error_full_name'])): ?>
                        <span class="field-error"><?= $_SESSION['error_full_name'] ?></span>
                        <?php unset($_SESSION['error_full_name']); ?>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label">Course</label>
                    <input type="text" name="course"
                        value="<?= htmlspecialchars($_SESSION['old_course'] ?? $student['course']) ?>"
                        class="text-input">
                    <?php if (isset($_SESSION['error_course'])): ?>
                        <span class="field-error"><?= $_SESSION['error_course'] ?></span>
                        <?php unset($_SESSION['error_course']); ?>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label">Year Level</label>
                    <select name="year_level"
                        class="select-input">
                        <?php foreach (['1st Year', '2nd Year', '3rd Year', '4th Year'] as $yl): ?>
                            <option value="<?= $yl ?>" <?= (($_SESSION['old_year_level'] ?? $student['year_level']) === $yl) ? 'selected' : '' ?>>
                                <?= $yl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($_SESSION['error_year_level'])): ?>
                        <span class="field-error"><?= $_SESSION['error_year_level'] ?></span>
                        <?php unset($_SESSION['error_year_level']); ?>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email"
                        value="<?= htmlspecialchars($_SESSION['old_email'] ?? $student['email']) ?>"
                        class="text-input">
                    <?php if (isset($_SESSION['error_email'])): ?>
                        <span class="field-error"><?= $_SESSION['error_email'] ?></span>
                        <?php unset($_SESSION['error_email']); ?>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact_number"
                        value="<?= htmlspecialchars($_SESSION['old_contact_number'] ?? $student['contact_number']) ?>"
                        class="text-input">
                    <?php if (isset($_SESSION['error_contact_number'])): ?>
                        <span class="field-error"><?= $_SESSION['error_contact_number'] ?></span>
                        <?php unset($_SESSION['error_contact_number']); ?>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username"
                        value="<?= htmlspecialchars($_SESSION['old_username'] ?? $student['username']) ?>"
                        class="text-input">
                    <?php if (isset($_SESSION['error_username'])): ?>
                        <span class="field-error"><?= $_SESSION['error_username'] ?></span>
                        <?php unset($_SESSION['error_username']); ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>
                <a href="../students.php" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>

</div>


<?php
unset(
    $_SESSION['old_school_id'], $_SESSION['old_full_name'], $_SESSION['old_course'],
    $_SESSION['old_year_level'], $_SESSION['old_email'], $_SESSION['old_contact_number'],
    $_SESSION['old_username']
);
require_once __DIR__ . '/../../includes/footer.php';
?>
