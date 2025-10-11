<?php
session_start();
if (empty($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}
include("../../config/database.php");

$id = $_GET['id'] ?? 0;

// Lấy thông tin khách hàng để hiển thị form
$customer = $conn->query("SELECT * FROM users WHERE MaKH=$id")->fetch_assoc();

if (!$customer) {
    echo "Không tìm thấy khách hàng này.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $HoTen = $_POST['HoTen'];
    $Email = $_POST['Email'];
    $SoDienThoai = $_POST['SoDienThoai'];

    $sql = "UPDATE users SET HoTen='$HoTen', Email='$Email', SoDienThoai='$SoDienThoai' WHERE MaKH=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: ../user/users.php");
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
<link rel="stylesheet" href="../../assets/css/admin-common.css">
</head>
<body>
<div class="main-content">
    <div class="form-container">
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