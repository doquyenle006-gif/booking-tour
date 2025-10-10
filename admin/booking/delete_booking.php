<?php
session_start();
if (empty($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}
include("../../config/database.php");

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $sql = "DELETE FROM bookings WHERE MaBooking=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: bookings.php");
        exit;
    } else {
        echo "Lỗi: " . $conn->error;
    }
} else {
    echo "ID đơn đặt không hợp lệ.";
}
?>