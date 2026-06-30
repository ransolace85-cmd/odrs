<?php
require_once __DIR__ . '/config/database.php';

// Clear remember-me cookies
setcookie('remember_token', '', time() - 3600, '/');
setcookie('remember_role',  '', time() - 3600, '/');

// Destroy session
session_unset();
session_destroy();

header('Location: ' . BASE_URL . '/login.php');
exit;
