<?php
session_start();
if (empty($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}
include("../../config/database.php");

$id = $_GET['id'] ?? 0;

// Lấy thông tin khách hàng để hiển thị form
$customer = $conn->query("SELECT * FROM customers WHERE MaKH=$id")->fetch_assoc();

if (!$customer) {
    echo "Không tìm thấy khách hàng này.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $HoTen = $_POST['HoTen'];
    $Email = $_POST['Email'];
    $SoDienThoai = $_POST['SoDienThoai'];

    $sql = "UPDATE customers SET HoTen='$HoTen', Email='$Email', SoDienThoai='$SoDienThoai' WHERE MaKH=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: customers.php");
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
<title>Sửa Khách Hàng</title>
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
form input[type="email"],
form input[type="tel"] {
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
        <h2>✏️ Sửa Khách Hàng #<?= $customer['MaKH'] ?></h2>
        <form method="POST">
            <label>Họ tên:</label>
            <input type="text" name="HoTen" value="<?= htmlspecialchars($customer['HoTen']) ?>" required>

            <label>Email:</label>
            <input type="email" name="Email" value="<?= htmlspecialchars($customer['Email']) ?>" required>

            <label>Số điện thoại:</label>
            <input type="tel" name="SoDienThoai" value="<?= htmlspecialchars($customer['SoDienThoai']) ?>">

            <button type="submit">Cập nhật</button>
        </form>
    </div>
</div>
</body>
</html>