<?php
session_start();
if (empty($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}
include("../../config/database.php");

$id = $_GET['id'] ?? 0;
$tour = $conn->query("SELECT * FROM tour WHERE MaTour=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $TenTour = $_POST['TenTour'];
    $DiaDiem = $_POST['DiaDiem'];
    $Gia = $_POST['Gia'];
    $NgayKH = $_POST['NgayKhoiHanh'];
    $NgayKT = $_POST['NgayKetThuc'];
    $HuongDanVien = $_POST['HuongDanVien'];
    $hinhAnh = $tour['hinhAnh'];

    if (!empty($_FILES['hinhAnh']['name'])) {
        $hinhAnh = time() . "_" . basename($_FILES['hinhAnh']['name']);
        move_uploaded_file($_FILES['hinhAnh']['tmp_name'], "../../assets/images/$hinhAnh");
    }

    $sql = "UPDATE tour SET TenTour='$TenTour', DiaDiem='$DiaDiem', Gia='$Gia', NgayKhoiHanh='$NgayKH', NgayKetThuc='$NgayKT', HuongDanVien='$HuongDanVien', hinhAnh='$hinhAnh' WHERE MaTour=$id";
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
<title>Sửa Tour</title>
<link rel="stylesheet" href="../../assets/css/admin-common.css">
</head>
<body>
<div class="main-content">
    <div class="form-container">
        <h2>✏️ Sửa Tour</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Tên Tour:</label>
            <input type="text" name="TenTour" value="<?= htmlspecialchars($tour['TenTour']) ?>">

            <label>Địa điểm:</label>
            <input type="text" name="DiaDiem" value="<?= htmlspecialchars($tour['DiaDiem']) ?>">

            <label>Giá:</label>
            <input type="number" name="Gia" value="<?= htmlspecialchars($tour['Gia']) ?>">

            <label>Ngày khởi hành:</label>
            <input type="date" name="NgayKhoiHanh" value="<?= htmlspecialchars($tour['NgayKhoiHanh']) ?>">

            <label>Ngày kết thúc:</label>
            <input type="date" name="NgayKetThuc" value="<?= htmlspecialchars($tour['NgayKetThuc']) ?>">

            <label>HDV:</label>
            <input type="text" name="HuongDanVien" value="<?= htmlspecialchars($tour['HuongDanVien']) ?>">

            <label>Ảnh hiện tại:</label>
            <img src="../../assets/images/<?= htmlspecialchars($tour['hinhAnh']) ?>" alt="Ảnh Tour">
            
            <label>Ảnh mới (nếu muốn thay đổi):</label>
            <input type="file" name="hinhAnh">

            <button type="submit">Cập nhật</button>
        </form>
    </div>
</div>
</body>
</html>
