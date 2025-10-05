<?php
session_start();
if (!isset($_SESSION['admin'])) $_SESSION['admin'] = true; // tạm thời test
include("../../config/database.php");

$keyword = $_GET['keyword'] ?? '';
$sql = "SELECT * FROM tour WHERE TenTour LIKE '%$keyword%' OR DiaDiem LIKE '%$keyword%'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Tìm kiếm Tour</title>
</head>
<body>
<h2>🔍 Tìm kiếm Tour</h2>
<form method="GET">
<input type="text" name="keyword" placeholder="Nhập tên hoặc địa điểm..." value="<?= htmlspecialchars($keyword) ?>">
<button type="submit">Tìm</button>
</form>
<hr>
<table border="1" cellspacing="0" cellpadding="6">
<tr><th>ID</th><th>Tên Tour</th><th>Địa điểm</th><th>Giá</th><th>Ảnh</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
<td><?= $row['MaTour'] ?></td>
<td><?= htmlspecialchars($row['TenTour']) ?></td>
<td><?= htmlspecialchars($row['DiaDiem']) ?></td>
<td><?= number_format($row['Gia']) ?>₫</td>
<td><img src="../../assets/images/<?= $row['hinhAnh'] ?>" width="70"></td>
</tr>
<?php } ?>
</table>
</body>
</html>
