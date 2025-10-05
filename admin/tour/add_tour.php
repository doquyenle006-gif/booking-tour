<?php
include '../includes/sidebar.php'; // Bao gồm sidebar
// session_start() đã được gọi trong sidebar.php
// if (!isset($_SESSION['admin'])) $_SESSION['admin'] = true; // Đã được xử lý trong sidebar.php
include("../../config/database.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $TenTour = $_POST['TenTour'];
    $DiaDiem = $_POST['DiaDiem'];
    $Gia = $_POST['Gia'];
    $NgayKH = $_POST['NgayKhoiHanh'];
    $HuongDanVien = $_POST['HuongDanVien'];
    $hinhAnh = "";

    if (!empty($_FILES['hinhAnh']['name'])) {
        $hinhAnh = time() . "_" . basename($_FILES['hinhAnh']['name']);
        move_uploaded_file($_FILES['hinhAnh']['tmp_name'], "../../assets/images/$hinhAnh");
    }

    $sql = "INSERT INTO tour (TenTour, DiaDiem, Gia, NgayKhoiHanh, HuongDanVien, hinhAnh)
            VALUES ('$TenTour', '$DiaDiem', '$Gia', '$NgayKH', '$HuongDanVien', '$hinhAnh')";
    $conn->query($sql);
    header("Location: list_tour.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thêm Tour</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    display: flex;
    height: 100vh;
    overflow: hidden; /* Prevent scrollbars on body */
    padding-left: 250px; /* Để lại không gian cho sidebar cố định */
    background: #f0f2f5; /* Đặt màu nền thống nhất */
}

.main-content {
    flex-grow: 1;
    padding: 20px;
    overflow-y: auto; /* Allow scrolling for main content */
}

.container {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    max-width: 800px; /* Điều chỉnh max-width cho form */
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
form input[type="date"],
form input[type="file"] {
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
        <h2>➕ Thêm Tour Mới</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Tên Tour:</label>
            <input type="text" name="TenTour" required>

            <label>Địa điểm:</label>
            <input type="text" name="DiaDiem">

            <label>Giá:</label>
            <input type="number" name="Gia">

            <label>Ngày khởi hành:</label>
            <input type="date" name="NgayKhoiHanh">

            <label>HDV:</label>
            <input type="text" name="HuongDanVien">

            <label>Ảnh:</label>
            <input type="file" name="hinhAnh">

            <button type="submit">Lưu</button>
        </form>
    </div>
</div>
</body>
</html>
