<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: /shop-system/admin/login.php");
    exit();
}
?>