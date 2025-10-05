<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$res = $conn->query("SELECT * FROM tour WHERE MaTour = $id");
$t = $res->fetch_assoc();

if (!$t) {
    echo "<div class='alert'>Không tìm thấy tour.</div>";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}
?>
<h2><?= htmlspecialchars($t['TenTour']) ?></h2>
<img src="<?= '../assets/images/'.htmlspecialchars($t['hinhAnh']) ?>" style="max-width:500px;">
<p><b>Địa điểm:</b> <?= htmlspecialchars($t['DiaDiem']) ?></p>
<p><b>Ngày:</b> <?= $t['NgayKhoiHanh'] ?> → <?= $t['NgayKetThuc'] ?></p>
<p><b>Giá:</b> <?= formatPrice($t['Gia']) ?></p>
<p><b>Hướng dẫn viên:</b> <?= htmlspecialchars($t['HuongDanVien']) ?> — <?= htmlspecialchars($t['SoDienThoai']) ?></p>
<p><a class="btn" href="booking.php?id=<?= $t['MaTour'] ?>">Đặt tour</a> | <a href="index.php">Quay lại</a></p>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
