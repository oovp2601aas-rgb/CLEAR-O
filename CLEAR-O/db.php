<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');   // ganti sesuai MySQL kamu
define('DB_PASS', '');       // ganti password MySQL kamu
define('DB_NAME', 'clear_o');
$pdo = new PDO(
    "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8",
    DB_USER, DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
?>