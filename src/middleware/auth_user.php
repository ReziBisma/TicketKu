<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_login']) || $_SESSION['user_login'] !== true) {
    header("Location: ../public/login_user.php");
    exit;
}
