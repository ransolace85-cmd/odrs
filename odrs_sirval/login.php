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

$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - University ODRS</title>
    <meta name="description" content="Sign in to the University Online Document Request System to request official academic documents.">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            background: linear-gradient(135deg, var(--maroon-800) 0%, var(--maroon-600) 50%, var(--maroon-700) 100%);
        }
        .login-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgb(0 0 0 / 0.25);
            width: 100%;
            max-width: 26rem;
            padding: 2.5rem 2rem;
        }
        .login-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .login-logo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.5rem;
            height: 3.5rem;
            background: linear-gradient(135deg, var(--maroon-700), var(--maroon-500));
            border-radius: 0.75rem;
            margin-bottom: 0.75rem;
        }
        .login-logo-icon svg {
            width: 1.75rem;
            height: 1.75rem;
            fill: #fff;
        }
        .login-title {
            font-size: 1.375rem;
            font-weight: 700;
            color: var(--stone-900);
            margin: 0 0 0.25rem 0;
            text-align: center;
        }
        .login-subtitle {
            font-size: 0.8125rem;
            color: var(--stone-500);
            text-align: center;
            margin: 0 0 1.75rem 0;
        }
        .tab-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--stone-100);
            border-radius: var(--radius-lg);
            padding: 0.25rem;
            margin-bottom: 1.5rem;
        }
        .tab-btn {
            background: transparent;
            border: none;
            border-radius: calc(var(--radius-lg) - 2px);
            padding: 0.5rem 0;
            font-size: 0.875rem;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            color: var(--stone-500);
            transition: all 0.15s ease;
        }
        .tab-btn.active {
            background: #fff;
            color: var(--maroon-700);
            box-shadow: 0 1px 3px rgb(0 0 0 / 0.1);
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--stone-700);
            margin-bottom: 0.375rem;
        }
        .remember-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
            color: var(--stone-600);
        }
        .btn-full {
            width: 100%;
            padding: 0.625rem;
            font-size: 0.9375rem;
            font-weight: 600;
        }
        .login-footer {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.8125rem;
            color: var(--stone-500);
        }
        .login-footer a {
            color: var(--maroon-600);
            font-weight: 500;
        }
        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-logo">
            <div class="login-logo-icon">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM6 20V4h5v7h7v9H6z"/>
                </svg>
            </div>
            <h1 class="login-title">University ODRS</h1>
            <p class="login-subtitle">Online Document Request System</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" style="margin-bottom:1rem;" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success" style="margin-bottom:1rem;" role="alert">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <div class="tab-group" role="tablist" aria-label="Login role">
            <button type="button" id="tab-student" class="tab-btn active" role="tab" aria-selected="true" onclick="switchTab('student')">Student</button>
            <button type="button" id="tab-admin"   class="tab-btn"        role="tab" aria-selected="false" onclick="switchTab('admin')">Admin</button>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/actions/auth/login.php" id="login-form">
            <input type="hidden" name="role" id="role-input" value="student">

            <div class="form-group">
                <label for="login_id" class="form-label" id="login-id-label">Username or Email</label>
                <input
                    type="text"
                    id="login_id"
                    name="login_id"
                    class="text-input"
                    placeholder="Enter your username or email"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="text-input"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <label class="remember-row">
                <input type="checkbox" name="remember" id="remember"> Keep me signed in
            </label>

            <button type="submit" class="btn btn-primary btn-full">Sign In</button>
        </form>

        <div class="login-footer" id="register-link">
            Don't have an account? <a href="<?= BASE_URL ?>/register.php">Register here</a>
        </div>
    </div>
</div>

<script>
function switchTab(role) {
    document.getElementById('role-input').value = role;

    document.querySelectorAll('.tab-btn').forEach(function(btn) {
        btn.classList.remove('active');
        btn.setAttribute('aria-selected', 'false');
    });
    var activeTab = document.getElementById('tab-' + role);
    activeTab.classList.add('active');
    activeTab.setAttribute('aria-selected', 'true');

    var label = document.getElementById('login-id-label');
    var input = document.getElementById('login_id');
    var footer = document.getElementById('register-link');

    if (role === 'admin') {
        label.textContent = 'Username';
        input.placeholder = 'Enter your admin username';
        footer.style.display = 'none';
    } else {
        label.textContent = 'Username or Email';
        input.placeholder = 'Enter your username or email';
        footer.style.display = 'block';
    }
}
</script>
</body>
</html>
