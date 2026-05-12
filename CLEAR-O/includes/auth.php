<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../login.php');
        exit;
    }
}
function requirePetugas() {
    requireLogin();
    if ($_SESSION['role'] === 'warga') {
        header('Location: ../warga/dashboard.php');
        exit;
    }
}
function requireWarga() {
    requireLogin();
    if ($_SESSION['role'] !== 'warga') {
        header('Location: ../petugas/dashboard.php');
        exit;
    }
}
?>