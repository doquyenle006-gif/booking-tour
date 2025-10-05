<?php
session_start();
// Test admin tạm thời
if (!isset($_SESSION['admin'])) $_SESSION['admin'] = true;

include("../../config/database.php");
$result = $conn->query("SELECT * FROM tour ORDER BY MaTour ASC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách Tour</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background: url('../../assets/images/images (1).jpg') no-repeat center center fixed;
    background-size: cover;
}

/* Container bảng nổi trên nền */
.container {
    background: rgba(255, 255, 255, 0.98);
    margin: 40px auto;
    padding: 20px;
    border-radius: 12px;
    max-width: 1200px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    overflow-x: auto;
}

/* Tiêu đề */
h2 {
    text-align: center;
    color: #333;
}

/* Navigation */
nav {
    text-align: center;
    margin-bottom: 15px;
}

nav a {
    margin: 0 10px;
    text-decoration: none;
    font-weight: bold;
    color: #007bff;
}

nav a:hover { color: #0056b3; }

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    border: 1px solid #ccc;
    text-align: center;
}

th {
    background-color: #007bff;
    color: #fff;
}

tr:nth-child(even) { background-color: rgba(0,0,0,0.05); }
tr:hover { background-color: rgba(0,0,0,0.1); }

img { width: 70px; border-radius: 6px; }

a.action-link { margin: 0 5px; color: #007bff; text-decoration: none; }
a.action-link:hover { color: #dc3545; }
</style>
</head>
<body>
<div class="container">
<h2>📋 Danh sách Tour</h2>
<nav>
    <a href="add_tour.php">➕ Thêm Tour</a> | 
    <a href="search_tour.php">🔍 Tìm kiếm</a>
</nav>

<table>
<tr>
<th>ID</th>
<th>Tên Tour</th>
<th>Địa điểm</th>
<th>Giá</th>
<th>Ngày KH</th>
<th>HDV</th>
<th>Ảnh</th>
<th>Thao tác</th>
</tr>
<?php if($result->num_rows>0): while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['MaTour'] ?></td>
<td><?= htmlspecialchars($row['TenTour']) ?></td>
<td><?= htmlspecialchars($row['DiaDiem']) ?></td>
<td><?= number_format($row['Gia']) ?>₫</td>
<td><?= $row['NgayKhoiHanh'] ?></td>
<td><?= htmlspecialchars($row['HuongDanVien']) ?></td>
<td><img src="../../assets/images/<?= htmlspecialchars($row['hinhAnh']) ?>" alt=""></td>
<td>
<a class="action-link" href="update_tour.php?id=<?= $row['MaTour'] ?>">✏️ Sửa</a>
<a class="action-link" href="delete_tour.php?id=<?= $row['MaTour'] ?>" onclick="return confirm('Xóa tour này?')">🗑️ Xóa</a>
</td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="8">Chưa có tour nào.</td></tr>
<?php endif; ?>
</table>
</div>
</body>
</html>
