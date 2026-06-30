<?php
require_once __DIR__ . '/config/database.php';

if (isset($_SESSION['user_id'])) {
    $target = ($_SESSION['role'] === 'admin') ? '/admin/dashboard.php' : '/student/dashboard.php';
    header('Location: ' . BASE_URL . $target);
    exit;
}

$error   = $_SESSION['error']   ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error'], $_SESSION['success']);

// Field-level errors
$errors = [
    'school_id'      => $_SESSION['error_school_id']      ?? null,
    'full_name'      => $_SESSION['error_full_name']      ?? null,
    'course'         => $_SESSION['error_course']         ?? null,
    'year_level'     => $_SESSION['error_year_level']     ?? null,
    'email'          => $_SESSION['error_email']          ?? null,
    'contact_number' => $_SESSION['error_contact_number'] ?? null,
    'username'       => $_SESSION['error_username']       ?? null,
    'password'       => $_SESSION['error_password']       ?? null,
];

$old = [
    'school_id'      => $_SESSION['old_school_id']      ?? '',
    'full_name'      => $_SESSION['old_full_name']      ?? '',
    'course'         => $_SESSION['old_course']         ?? '',
    'year_level'     => $_SESSION['old_year_level']     ?? '',
    'email'          => $_SESSION['old_email']          ?? '',
    'contact_number' => $_SESSION['old_contact_number'] ?? '',
    'username'       => $_SESSION['old_username']       ?? '',
];

foreach (array_keys($errors) as $k) {
    unset($_SESSION['error_' . $k]);
}
foreach (array_keys($old) as $k) {
    unset($_SESSION['old_' . $k]);
}

$pageTitle = 'Register';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - University ODRS</title>
    <meta name="description" content="Create a student account to start requesting official academic documents from the University ODRS.">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .register-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 2.5rem 1rem;
            background: linear-gradient(135deg, var(--maroon-800) 0%, var(--maroon-600) 50%, var(--maroon-700) 100%);
        }
        .register-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgb(0 0 0 / 0.25);
            width: 100%;
            max-width: 36rem;
            padding: 2.5rem 2rem;
        }
        .register-header {
            text-align: center;
            margin-bottom: 1.75rem;
        }
        .register-logo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.5rem;
            height: 3.5rem;
            background: linear-gradient(135deg, var(--maroon-700), var(--maroon-500));
            border-radius: 0.75rem;
            margin-bottom: 0.75rem;
        }
        .register-logo-icon svg {
            width: 1.75rem;
            height: 1.75rem;
            fill: #fff;
        }
        .register-title {
            font-size: 1.375rem;
            font-weight: 700;
            color: var(--stone-900);
            margin: 0 0 0.25rem 0;
        }
        .register-subtitle {
            font-size: 0.8125rem;
            color: var(--stone-500);
            margin: 0;
        }
        .field-error {
            color: var(--red-500);
            font-size: 0.8125rem;
            margin-top: 0.25rem;
        }
        .form-group {
            margin-bottom: 0;
        }
        .btn-full {
            width: 100%;
            padding: 0.625rem;
            font-size: 0.9375rem;
            font-weight: 600;
        }
        .register-footer {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.8125rem;
            color: var(--stone-500);
        }
        .register-footer a {
            color: var(--maroon-600);
            font-weight: 500;
        }
        .register-footer a:hover {
            text-decoration: underline;
        }
        .password-hint {
            font-size: 0.75rem;
            color: var(--stone-400);
            margin-top: 0.25rem;
        }
    </style>
</head>
<body>
<div class="register-wrapper">
    <div class="register-card">
        <div class="register-header">
            <div class="register-logo-icon">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM6 20V4h5v7h7v9H6z"/>
                </svg>
            </div>
            <h1 class="register-title">Create an Account</h1>
            <p class="register-subtitle">University Online Document Request System</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" style="margin-bottom:1.25rem;" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success" style="margin-bottom:1.25rem;" role="alert">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/actions/auth/register.php" novalidate>

            <div class="form-grid" style="margin-bottom:1rem;">
                <div class="form-group">
                    <label for="school_id" class="form-label">School ID <span style="color:var(--red-500)">*</span></label>
                    <input type="text" id="school_id" name="school_id" class="text-input" value="<?= htmlspecialchars($old['school_id']) ?>" placeholder="e.g. 2023-00001" required>
                    <?php if ($errors['school_id']): ?><p class="field-error"><?= htmlspecialchars($errors['school_id']) ?></p><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="full_name" class="form-label">Full Name <span style="color:var(--red-500)">*</span></label>
                    <input type="text" id="full_name" name="full_name" class="text-input" value="<?= htmlspecialchars($old['full_name']) ?>" placeholder="Juan Dela Cruz" required>
                    <?php if ($errors['full_name']): ?><p class="field-error"><?= htmlspecialchars($errors['full_name']) ?></p><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="course" class="form-label">Course <span style="color:var(--red-500)">*</span></label>
                    <input type="text" id="course" name="course" class="text-input" value="<?= htmlspecialchars($old['course']) ?>" placeholder="e.g. BS Computer Science" required>
                    <?php if ($errors['course']): ?><p class="field-error"><?= htmlspecialchars($errors['course']) ?></p><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="year_level" class="form-label">Year Level <span style="color:var(--red-500)">*</span></label>
                    <select id="year_level" name="year_level" class="select-input" required>
                        <option value="">Select year level</option>
                        <?php foreach (['1st Year','2nd Year','3rd Year','4th Year','5th Year','Graduate'] as $yr): ?>
                            <option value="<?= $yr ?>" <?= $old['year_level'] === $yr ? 'selected' : '' ?>><?= $yr ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($errors['year_level']): ?><p class="field-error"><?= htmlspecialchars($errors['year_level']) ?></p><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address <span style="color:var(--red-500)">*</span></label>
                    <input type="email" id="email" name="email" class="text-input" value="<?= htmlspecialchars($old['email']) ?>" placeholder="student@university.edu.ph" required>
                    <?php if ($errors['email']): ?><p class="field-error"><?= htmlspecialchars($errors['email']) ?></p><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="contact_number" class="form-label">Contact Number <span style="color:var(--red-500)">*</span></label>
                    <input type="tel" id="contact_number" name="contact_number" class="text-input" value="<?= htmlspecialchars($old['contact_number']) ?>" placeholder="09XXXXXXXXX" required>
                    <?php if ($errors['contact_number']): ?><p class="field-error"><?= htmlspecialchars($errors['contact_number']) ?></p><?php endif; ?>
                </div>

                <div class="form-group form-col-span-2">
                    <label for="username" class="form-label">Username <span style="color:var(--red-500)">*</span></label>
                    <input type="text" id="username" name="username" class="text-input" value="<?= htmlspecialchars($old['username']) ?>" placeholder="Choose a unique username" autocomplete="username" required>
                    <?php if ($errors['username']): ?><p class="field-error"><?= htmlspecialchars($errors['username']) ?></p><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password <span style="color:var(--red-500)">*</span></label>
                    <input type="password" id="password" name="password" class="text-input" placeholder="Min. 8 chars" autocomplete="new-password" required>
                    <p class="password-hint">At least 8 characters with 1 uppercase, 1 number, and 1 special character.</p>
                    <?php if ($errors['password']): ?><p class="field-error"><?= htmlspecialchars($errors['password']) ?></p><?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="confirm_password" class="form-label">Confirm Password <span style="color:var(--red-500)">*</span></label>
                    <input type="password" id="confirm_password" name="confirm_password" class="text-input" placeholder="Re-enter your password" autocomplete="new-password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-full" style="margin-top:0.5rem;">Create Account</button>
        </form>

        <div class="register-footer">
            Already have an account? <a href="<?= BASE_URL ?>/login.php">Sign in here</a>
        </div>
    </div>
</div>
</body>
</html>
