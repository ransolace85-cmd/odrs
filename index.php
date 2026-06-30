<?php
require_once __DIR__ . '/config/database.php';

if (isset($_SESSION['user_id'])) {
    $target = ($_SESSION['role'] === 'admin') ? '/admin/dashboard.php' : '/student/dashboard.php';
    header('Location: ' . BASE_URL . $target);
} else {
    header('Location: ' . BASE_URL . '/login.php');
}
exit;
