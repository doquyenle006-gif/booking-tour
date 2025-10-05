<?php
session_start();
if (!isset($_SESSION['admin'])) $_SESSION['admin'] = true; // tạm thời test
include("../../config/database.php");

$id = $_GET['id'] ?? 0;
$tour = $conn->query("SELECT * FROM tour WHERE MaTour=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $TenTour = $_POST['TenTour'];
    $DiaDiem = $_POST['DiaDiem'];
    $Gia = $_POST['Gia'];
    $NgayKH = $_POST['NgayKhoiHanh'];
    $HuongDanVien = $_POST['HuongDanVien'];
    $hinhAnh = $tour['hinhAnh'];

    if (!empty($_FILES['hinhAnh']['name'])) {
        $hinhAnh = time() . "_" . basename($_FILES['hinhAnh']['name']);
        move_uploaded_file($_FILES['hinhAnh']['tmp_name'], "../../assets/images/$hinhAnh");
    }

    $sql = "UPDATE tour SET TenTour='$TenTour', DiaDiem='$DiaDiem', Gia='$Gia', NgayKhoiHanh='$NgayKH', HuongDanVien='$HuongDanVien', hinhAnh='$hinhAnh' WHERE MaTour=$id";
    $conn->query($sql);
    header("Location: list_tour.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Sửa Tour</title>
</head>
<body>
<h2>✏️ Sửa Tour</h2>
<form method="POST" enctype="multipart/form-data">
<label>Tên Tour:</label><input name="TenTour" value="<?= $tour['TenTour'] ?>"><br>
<label>Địa điểm:</label><input name="DiaDiem" value="<?= $tour['DiaDiem'] ?>"><br>
<label>Giá:</label><input type="number" name="Gia" value="<?= $tour['Gia'] ?>"><br>
<label>Ngày khởi hành:</label><input type="date" name="NgayKhoiHanh" value="<?= $tour['NgayKhoiHanh'] ?>"><br>
<label>HDV:</label><input name="HuongDanVien" value="<?= $tour['HuongDanVien'] ?>"><br>
<label>Ảnh mới:</label><input type="file" name="hinhAnh"><br>
<img src="../../assets/images/<?= $tour['hinhAnh'] ?>" width="100"><br><br>
<button type="submit">Cập nhật</button>
</form>
</body>
</html>
