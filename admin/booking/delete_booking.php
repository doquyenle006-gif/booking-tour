<?php
include '../includes/sidebar.php';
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