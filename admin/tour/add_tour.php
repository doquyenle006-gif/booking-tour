<?php
session_start();
if (!isset($_SESSION['admin'])) $_SESSION['admin'] = true; // tạm thời test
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
</head>
<body>
<h2>➕ Thêm Tour Mới</h2>
<form method="POST" enctype="multipart/form-data">
<label>Tên Tour:</label><input name="TenTour" required><br>
<label>Địa điểm:</label><input name="DiaDiem"><br>
<label>Giá:</label><input type="number" name="Gia"><br>
<label>Ngày khởi hành:</label><input type="date" name="NgayKhoiHanh"><br>
<label>HDV:</label><input name="HuongDanVien"><br>
<label>Ảnh:</label><input type="file" name="hinhAnh"><br><br>
<button type="submit">Lưu</button>
</form>
</body>
</html>
