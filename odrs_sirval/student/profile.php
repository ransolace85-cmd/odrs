<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$studentId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

$success = $_SESSION['success'] ?? null;
$error   = $_SESSION['error']   ?? null;
unset($_SESSION['success'], $_SESSION['error']);

$errors = [
    'username'         => $_SESSION['error_username']         ?? null,
    'current_password' => $_SESSION['error_current_password'] ?? null,
    'new_password'     => $_SESSION['error_new_password']     ?? null,
];
$oldUsername = $_SESSION['old_username'] ?? $student['username'];
unset($_SESSION['error_username'], $_SESSION['error_current_password'], $_SESSION['error_new_password'], $_SESSION['old_username']);

$pageTitle = 'My Profile';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navigation.php';
?>

<div class="page page-sm stack">

    <div>
        <h1 class="page-title">My Profile</h1>
        <p class="page-subtitle">View your information and update your account credentials.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <!-- Read-only student info -->
    <div class="card card-padded">
        <h2 class="card-title">Student Information</h2>
        <div class="detail-grid">
            <div>
                <p class="detail-label">Full Name</p>
                <p class="detail-value"><?= htmlspecialchars($student['full_name']) ?></p>
            </div>
            <div>
                <p class="detail-label">School ID</p>
                <p class="detail-value"><?= htmlspecialchars($student['school_id']) ?></p>
            </div>
            <div>
                <p class="detail-label">Course</p>
                <p class="detail-value"><?= htmlspecialchars($student['course']) ?></p>
            </div>
            <div>
                <p class="detail-label">Year Level</p>
                <p class="detail-value"><?= htmlspecialchars($student['year_level']) ?></p>
            </div>
            <div>
                <p class="detail-label">Email Address</p>
                <p class="detail-value"><?= htmlspecialchars($student['email']) ?></p>
            </div>
            <div>
                <p class="detail-label">Contact Number</p>
                <p class="detail-value"><?= htmlspecialchars($student['contact_number']) ?></p>
            </div>
            <div>
                <p class="detail-label">Member Since</p>
                <p class="detail-value"><?= date('F j, Y', strtotime($student['created_at'])) ?></p>
            </div>
        </div>
        <p style="font-size:0.8125rem;color:var(--stone-400);margin:0.75rem 0 0;">To update your personal details (name, email, etc.), please contact the registrar's office.</p>
    </div>

    <!-- Account settings -->
    <div class="card card-padded">
        <h2 class="card-title">Account Settings</h2>
        <form method="POST" action="<?= BASE_URL ?>/actions/account/update.php" class="form-stack">

            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input type="text" id="username" name="username" class="text-input"
                    value="<?= htmlspecialchars($oldUsername) ?>"
                    autocomplete="username" required>
                <?php if ($errors['username']): ?>
                    <p class="field-error"><?= htmlspecialchars($errors['username']) ?></p>
                <?php endif; ?>
            </div>

            <div style="border-top:1px solid var(--stone-100);padding-top:1rem;margin-top:0.5rem;">
                <p style="font-size:0.875rem;font-weight:500;color:var(--stone-700);margin:0 0 0.75rem 0;">Change Password <span style="font-weight:400;color:var(--stone-400)">(leave blank to keep current)</span></p>

                <div class="form-stack">
                    <div class="form-group">
                        <label class="form-label" for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" class="text-input"
                            placeholder="Min. 6 characters" autocomplete="new-password">
                        <?php if ($errors['new_password']): ?>
                            <p class="field-error"><?= htmlspecialchars($errors['new_password']) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="text-input"
                            placeholder="Re-enter new password" autocomplete="new-password">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="current_password">Current Password <span style="color:var(--red-500)">*</span></label>
                <input type="password" id="current_password" name="current_password" class="text-input"
                    placeholder="Required to save any changes" autocomplete="current-password" required>
                <?php if ($errors['current_password']): ?>
                    <p class="field-error"><?= htmlspecialchars($errors['current_password']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="<?= BASE_URL ?>/student/dashboard.php" class="text-link">Cancel</a>
            </div>
        </form>
    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
