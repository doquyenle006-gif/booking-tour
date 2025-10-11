<?php
include '../includes/sidebar.php'; // Bao gồm sidebar
// session_start() đã được gọi trong sidebar.php
// if (!isset($_SESSION['admin'])) header("Location: login.php"); // Đã được xử lý trong sidebar.php

include("../../config/database.php");

$keyword = $_GET['keyword'] ?? '';
// Lấy danh sách booking kèm tên khách và tour
$q = "SELECT b.MaBooking, b.NgayDat, b.SoLuong, b.TrangThai,
             t.TenTour, c.HoTen
      FROM bookings b
      LEFT JOIN tour t ON b.MaTour = t.MaTour
      LEFT JOIN users c ON b.MaKH = c.MaKH";

if (!empty($keyword)) {
    $q .= " WHERE t.TenTour LIKE '%$keyword%' OR c.HoTen LIKE '%$keyword%'";
}
$q .= " ORDER BY b.NgayDat DESC";

$res = $conn->query($q);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Quản lý đơn đặt</title>
<link rel="stylesheet" href="../../assets/css/admin-common.css">
</head>
<body>
<div class="main-content">
    <div class="page-header">
        <h2>📊 Quản lý Đặt Tour</h2>
        <p>Danh sách và quản lý các đơn đặt tour</p>
    </div>

    <div class="container">
        <div class="section-header">
            <h3>📋 Danh sách Đơn đặt</h3>
        </div>
        <div class="section-content">
            <div class="control-bar">
                <form method="GET" class="search-form">
                    <input type="text" name="keyword" placeholder="Tìm kiếm khách hàng hoặc tour..." value="<?= htmlspecialchars($keyword ?? '') ?>">
                    <button type="submit">🔍 Tìm kiếm</button>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Mã Booking</th>
                        <th>Khách hàng</th>
                        <th>Tour</th>
                        <th>Số lượng</th>
                        <th>Ngày đặt</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($res->num_rows > 0): ?>
                        <?php while($r = $res->fetch_assoc()): ?>
                            <tr>
                                <td><?= $r['MaBooking'] ?></td>
                                <td><?= htmlspecialchars($r['HoTen']) ?></td>
                                <td><?= htmlspecialchars($r['TenTour']) ?></td>
                                <td><?= $r['SoLuong'] ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($r['NgayDat'])) ?></td>
                                <td>
                                    <?php
                                    $status_class = '';
                                    if ($r['TrangThai'] == 'Đã xác nhận') $status_class = 'status-confirmed';
                                    elseif ($r['TrangThai'] == 'Chờ xử lý') $status_class = 'status-pending';
                                    else $status_class = 'status-cancelled';
                                    ?>
                                    <span class="status-badge <?= $status_class ?>">
                                        <?= htmlspecialchars($r['TrangThai']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-links">
                                        <a class="action-link edit" href="update_booking.php?id=<?= $r['MaBooking'] ?>">✏️ Sửa</a>
                                        <a class="action-link delete" href="delete_booking.php?id=<?= $r['MaBooking'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa đơn đặt này?')">🗑️ Xóa</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <p>📭 Chưa có đơn đặt nào trong hệ thống</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
