<?php
session_start();
if (empty($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}
include("../../config/database.php");

$id = $_GET['id'] ?? 0;

// Lấy thông tin booking để hiển thị form
$booking = $conn->query("SELECT b.MaBooking, b.NgayDat, b.SoLuong, b.TrangThai,
                               t.TenTour, c.HoTen
                        FROM bookings b
                        LEFT JOIN tour t ON b.MaTour = t.MaTour
                        LEFT JOIN customers c ON b.MaKH = c.MaKH
                        WHERE b.MaBooking = $id")->fetch_assoc();

if (!$booking) {
    echo "Không tìm thấy đơn đặt này.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $SoLuong = $_POST['SoLuong'];
    $TrangThai = $_POST['TrangThai'];

    $sql = "UPDATE bookings SET SoLuong='$SoLuong', TrangThai='$TrangThai' WHERE MaBooking=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: bookings.php");
        exit;
    } else {
        echo "Lỗi: " . $conn->error;
    }
}

include '../includes/sidebar.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Sửa Đơn Đặt</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    display: flex;
    height: 100vh;
    overflow: hidden;
    background: #f0f2f5;
}

.main-content {
    flex-grow: 1;
    padding: 20px;
    overflow-y: auto;
}

.container {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    max-width: 800px;
    width: 100%;
    margin: 20px auto;
}

h2 {
    text-align: center;
    color: #333;
    margin-bottom: 30px;
}

form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

form label {
    font-weight: bold;
    color: #555;
}

form input[type="text"],
form input[type="number"],
form select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}

form button {
    background-color: #007bff;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 18px;
    transition: background-color 0.3s ease;
}

form button:hover {
    background-color: #0056b3;
}
</style>
</head>
<body>
<div class="main-content">
    <div class="container">
        <h2>✏️ Sửa Đơn Đặt #<?= $booking['MaBooking'] ?></h2>
        <form method="POST">
            <label>Khách hàng:</label>
            <input type="text" value="<?= htmlspecialchars($booking['HoTen']) ?>" disabled>

            <label>Tour:</label>
            <input type="text" value="<?= htmlspecialchars($booking['TenTour']) ?>" disabled>

            <label>Số lượng:</label>
            <input type="number" name="SoLuong" value="<?= htmlspecialchars($booking['SoLuong']) ?>" required>

            <label>Trạng thái:</label>
            <select name="TrangThai">
                <option value="Chờ xác nhận" <?= ($booking['TrangThai'] == 'Chờ xác nhận') ? 'selected' : '' ?>>Chờ xác nhận</option>
                <option value="Đã xác nhận" <?= ($booking['TrangThai'] == 'Đã xác nhận') ? 'selected' : '' ?>>Đã xác nhận</option>
                <option value="Đã hủy" <?= ($booking['TrangThai'] == 'Đã hủy') ? 'selected' : '' ?>>Đã hủy</option>
            </select>

            <button type="submit">Cập nhật</button>
        </form>
    </div>
</div>
</body>
</html>