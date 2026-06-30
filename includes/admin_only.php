<?php
require_once __DIR__ . '/auth.php';

if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    die('Access denied. This page is for administrators only.');
}
