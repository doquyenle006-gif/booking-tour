<?php
session_start();
if (empty($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}
include("../../config/database.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $TenTour = $_POST['TenTour'];
    $DiaDiem = $_POST['DiaDiem'];
    $Gia = $_POST['Gia'];
    $NgayKH = $_POST['NgayKhoiHanh'];
    $NgayKT = $_POST['NgayKetThuc'];
    $HuongDanVien = $_POST['HuongDanVien'];
    $hinhAnh = "";

    if (!empty($_FILES['hinhAnh']['name'])) {
        $hinhAnh = time() . "_" . basename($_FILES['hinhAnh']['name']);
        move_uploaded_file($_FILES['hinhAnh']['tmp_name'], "../../assets/images/$hinhAnh");
    }

    $sql = "INSERT INTO tour (TenTour, DiaDiem, Gia, NgayKhoiHanh, NgayKetThuc, HuongDanVien, hinhAnh)
            VALUES ('$TenTour', '$DiaDiem', '$Gia', '$NgayKH', '$NgayKT', '$HuongDanVien', '$hinhAnh')";
    $conn->query($sql);
    header("Location: ../tour/tours.php");
    exit;
}

include '../includes/sidebar.php'; // Bao gồm sidebar
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thêm Tour</title>
<link rel="stylesheet" href="../../assets/css/admin-common.css">
</head>
<body>
<div class="main-content">
    <div class="form-container">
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

            <label>Ngày kết thúc:</label>
            <input type="date" name="NgayKetThuc">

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
