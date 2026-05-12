<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
} elseif ($_SESSION['role'] === 'warga') {
    header('Location: warga/dashboard.php');
} else {
    header('Location: petugas/dashboard.php');
}
exit;
?>