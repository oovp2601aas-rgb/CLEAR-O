<?php
session_start();
session_destroy();
header('Location: /CLEAR-O/login.php');
exit;
?>