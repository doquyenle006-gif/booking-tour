<?php
session_start();
// Bỏ check admin khi test
// if (!isset($_SESSION['admin'])) header("Location: login.php");

include("../config/database.php");

// Lấy danh sách booking kèm tên khách và tour
$q = "SELECT b.MaBooking, b.NgayDat, b.SoLuong, b.TrangThai, 
             t.TenTour, c.HoTen
      FROM bookings b
      LEFT JOIN tour t ON b.MaTour = t.MaTour
      LEFT JOIN customers c ON b.MaKH = c.MaKH
      ORDER BY b.NgayDat DESC";

$res = $conn->query($q);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Quản lý đơn đặt</title>
<style>
/* Body với ảnh nền full */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    min-height: 100vh;
    background: url('../assets/images/images.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-top: 40px;
}

/* Container bảng trắng rõ nét */
.container {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    max-width: 1100px;
    width: 95%;
}

/* Tiêu đề */
h2 {
    text-align: center;
    color: #333;
    margin-bottom: 30px;
}

/* Bảng */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}

th {
    background-color: #007bff;
    color: #fff;
    font-weight: bold;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f1f1f1;
}

a {
    color: #007bff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
<h2>📋 Danh sách đơn đặt</h2>
<table>
<tr>
  <th>#</th>
  <th>Khách</th>
  <th>Tour</th>
  <th>Số lượng</th>
  <th>Ngày đặt</th>
  <th>Trạng thái</th>
</tr>
<?php if ($res->num_rows > 0): ?>
  <?php while($r = $res->fetch_assoc()): ?>
<tr>
  <td><?= $r['MaBooking'] ?></td>
  <td><?= htmlspecialchars($r['HoTen']) ?></td>
  <td><?= htmlspecialchars($r['TenTour']) ?></td>
  <td><?= $r['SoLuong'] ?></td>
  <td><?= $r['NgayDat'] ?></td>
  <td><?= htmlspecialchars($r['TrangThai']) ?></td>
</tr>
  <?php endwhile; ?>
<?php else: ?>
<tr><td colspan="6">Chưa có booking nào.</td></tr>
<?php endif; ?>
</table>
</div>
</body>
</html>
