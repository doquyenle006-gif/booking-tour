<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/header.php';

$sql = "SELECT * FROM tour ORDER BY MaTour ASC";
$res = $conn->query($sql);
?>
<h2>Danh sách Tour</h2>
<table>
<tr>
    <th>ID</th><th>Ảnh</th><th>Tên Tour</th><th>Địa điểm</th><th>Ngày KH</th><th>Ngày KT</th><th>Giá</th><th>Chi tiết</th>
</tr>
<?php if ($res->num_rows): while($row = $res->fetch_assoc()): ?>
<tr>
    <td><?= $row['MaTour'] ?></td>
    <td><img src="<?= '../assets/images/'.htmlspecialchars($row['hinhAnh']) ?>" alt=""></td>
    <td><?= htmlspecialchars($row['TenTour']) ?></td>
    <td><?= htmlspecialchars($row['DiaDiem']) ?></td>
    <td><?= $row['NgayKhoiHanh'] ?></td>
    <td><?= $row['NgayKetThuc'] ?></td>
    <td><?= formatPrice($row['Gia']) ?></td>
    <td><a class="btn" href="tour_detail.php?id=<?= $row['MaTour'] ?>">Xem</a></td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="8">Chưa có tour nào.</td></tr>
<?php endif; ?>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
