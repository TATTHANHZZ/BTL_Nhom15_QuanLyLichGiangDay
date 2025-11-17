<?php
session_start();
if (isset($_SESSION["user_id"])) {
    if ($_SESSION["user_role"] === 'admin') {
        header("location: views/admin/dashboard.php");
    } else {
        header("location: views/lecturer/dashboard.php");
    }
    exit;
} else {
    header("location: login.php");
    exit;
}
?>