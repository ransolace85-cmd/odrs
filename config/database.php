<?php

$host = "localhost";
$port = 3307;
$dbname = "odrs_db";
$username = "root";
$password = "";

define('UPLOAD_DIR', __DIR__ . '/../uploads/payments/');
define('BASE_URL', '/odrs_sirval');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$timeout = 900;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    session_start();
    $_SESSION['error'] = 'Your session has expired. Please log in again.';
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}
if (isset($_SESSION['user_id'])) {
    $_SESSION['last_activity'] = time();
}

try {

    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch(PDOException $e){
    die("Connection Failed: " . $e->getMessage());
}

if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token']) && isset($_COOKIE['remember_role'])) {
    $cookieToken = $_COOKIE['remember_token'];
    $cookieRole  = $_COOKIE['remember_role'];

    if (in_array($cookieRole, ['student', 'admin'], true)) {
        if ($cookieRole === 'admin') {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE remember_token = ?");
        } else {
            $stmt = $pdo->prepare("SELECT * FROM students WHERE remember_token = ?");
        }
        $stmt->execute([$cookieToken]);
        $rememberedUser = $stmt->fetch();

        if ($rememberedUser) {
            $_SESSION['role']          = $cookieRole;
            $_SESSION['full_name']     = $rememberedUser['full_name'];
            $_SESSION['last_activity'] = time();

            $_SESSION['user_id'] = ($cookieRole === 'admin')
                ? $rememberedUser['admin_id']
                : $rememberedUser['student_id'];
        } else {
            setcookie('remember_token', '', time() - 3600, '/');
            setcookie('remember_role', '', time() - 3600, '/');
        }
    }
}
