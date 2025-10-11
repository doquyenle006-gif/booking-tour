<?php
// Migration script to add NgayKetThuc field to tour table
include("config/database.php");

echo "<h2>Migration: Thêm trường NgayKetThuc vào bảng tour</h2>";

// Check if NgayKetThuc column exists
$check_sql = "SHOW COLUMNS FROM tour LIKE 'NgayKetThuc'";
$result = $conn->query($check_sql);

if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✅ Trường NgayKetThuc đã tồn tại trong bảng tour</p>";
} else {
    // Add NgayKetThuc column
    $alter_sql = "ALTER TABLE tour ADD COLUMN NgayKetThuc DATE AFTER NgayKhoiHanh";
    if ($conn->query($alter_sql)) {
        echo "<p style='color: green;'>✅ Đã thêm trường NgayKetThuc vào bảng tour</p>";
        
        // Update existing tours to have end date (set to start date + 3 days as default)
        $update_sql = "UPDATE tour SET NgayKetThuc = DATE_ADD(NgayKhoiHanh, INTERVAL 3 DAY) WHERE NgayKetThuc IS NULL";
        if ($conn->query($update_sql)) {
            echo "<p style='color: green;'>✅ Đã cập nhật ngày kết thúc cho các tour hiện có</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ Không thể cập nhật ngày kết thúc: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Lỗi khi thêm trường NgayKetThuc: " . $conn->error . "</p>";
    }
}

echo "<p><a href='admin/tour/tours.php'>Quay lại quản lý tour</a></p>";
?>