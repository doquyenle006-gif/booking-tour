<?php
// includes/functions.php
function formatPrice($price) {
    return number_format($price, 0, ',', '.') . " VNĐ";
}

function requireAdmin() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['admin'])) {
        header('Location: ../admin/login.php');
        exit;
    }
}

function requireUser() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}
?>
