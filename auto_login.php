<?php
// No-login mode: single-PC setup, every visitor acts as the first super-admin on the first department.
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    include __DIR__ . '/connection.php';
    $u = $conn->query("SELECT user_id, fname, role FROM tbl_user WHERE role = 'super-admin' ORDER BY user_id LIMIT 1")->fetch_assoc();
    $d = $conn->query("SELECT Dept_name FROM tbl_department ORDER BY Dept_id LIMIT 1")->fetch_assoc();
    $_SESSION['user_id'] = $u['user_id'] ?? 1;
    $_SESSION['name'] = $u['fname'] ?? 'Admin';
    $_SESSION['role'] = 'super-admin';
    $_SESSION['department'] = $d['Dept_name'] ?? '';
}
