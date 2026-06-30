<?php
$role = $_SESSION['role'] ?? '';
$displayName = $_SESSION['full_name'] ?? '';

if ($role === 'admin') {
    $navLinks = [
        ['label' => 'Dashboard', 'href' => BASE_URL . '/admin/dashboard.php'],
        ['label' => 'Students',  'href' => BASE_URL . '/admin/students.php'],
        ['label' => 'Requests',  'href' => BASE_URL . '/admin/requests.php'],
        ['label' => 'Payments',  'href' => BASE_URL . '/admin/payments.php'],
        ['label' => 'Logs',      'href' => BASE_URL . '/admin/logs.php'],
    ];
} else {
    $navLinks = [
        ['label' => 'Dashboard', 'href' => BASE_URL . '/student/dashboard.php'],
        ['label' => 'New Request', 'href' => BASE_URL . '/student/instructions.php'],
        ['label' => 'My Requests', 'href' => BASE_URL . '/student/requests/track.php'],
        ['label' => 'Payments', 'href' => BASE_URL . '/student/payment.php'],
        ['label' => 'Profile',   'href' => BASE_URL . '/student/profile.php'],
    ];
}

$currentPath = $_SERVER['PHP_SELF'] ?? '';
?>
<nav class="navbar">
    <div class="navbar-inner">
        <span class="navbar-brand">University ODRS</span>
        <div class="navbar-links">
            <?php foreach ($navLinks as $link): ?>
                <?php $isActive = (strpos($currentPath, $link['href']) !== false); ?>
                <a href="<?= $link['href'] ?>"
                   class="nav-link<?= $isActive ? ' active' : '' ?>">
                    <?= htmlspecialchars($link['label']) ?>
                </a>
            <?php endforeach; ?>
            <span class="navbar-divider">|</span>
            <span class="navbar-user">
                <?= htmlspecialchars($displayName) ?> (<?= htmlspecialchars(ucfirst($role)) ?>)
            </span>
            <a href="<?= BASE_URL ?>/logout.php" class="navbar-logout">
                Logout
            </a>
        </div>
    </div>
</nav>
