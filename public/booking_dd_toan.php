<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$MaTour = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$userId = $_SESSION['user'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $soLuong = (int)$_POST['soluong'];
    $conn->query("INSERT INTO bookings (MaTour, MaKH, SoLuong) VALUES ($MaTour, $userId, $soLuong)");
    $msg = "Đặt tour thành công!";
}

$tq = $conn->query("SELECT * FROM tour WHERE MaTour=$MaTour")->fetch_assoc();
require_once __DIR__ . '/../includes/header.php';
?>
<h2>Đặt tour: <?= htmlspecialchars($tq['TenTour']) ?></h2>
<?php if ($msg) echo "<div class='alert'>$msg</div>"; ?>
<form method="POST">
    Số lượng khách: <input type="number" name="soluong" value="1" min="1" required>
    <button class="btn" type="submit">Xác nhận đặt</button>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
