<?php
include '../includes/sidebar.php';
include("../../config/database.php");

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $sql = "DELETE FROM customers WHERE MaKH=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: customers.php");
        exit;
    } else {
        echo "Lỗi: " . $conn->error;
    }
} else {
    echo "ID khách hàng không hợp lệ.";
}
?>