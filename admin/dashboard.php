<?php
include 'includes/sidebar.php'; // Bao gồm sidebar
include("../config/database.php");

// Lấy thống kê tổng quan
$total_tours = $conn->query("SELECT COUNT(*) as count FROM tour")->fetch_assoc()['count'];
$total_customers = $conn->query("SELECT COUNT(*) as count FROM users WHERE Quyen = 'user'")->fetch_assoc()['count'];
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];

// Lấy tổng doanh thu (giả sử tính từ giá tour và số lượng booking)
$revenue_query = "SELECT SUM(t.Gia * b.SoLuong) as total_revenue 
                  FROM bookings b 
                  JOIN tour t ON b.MaTour = t.MaTour 
                  WHERE b.TrangThai = 'Đã xác nhận'";
$total_revenue = $conn->query($revenue_query)->fetch_assoc()['total_revenue'] ?? 0;

// Lấy booking gần đây (6 booking mới nhất)
$recent_bookings = $conn->query("
    SELECT b.MaBooking, b.NgayDat, b.SoLuong, b.TrangThai,
           t.TenTour, c.HoTen, t.Gia
    FROM bookings b
    LEFT JOIN tour t ON b.MaTour = t.MaTour
    LEFT JOIN users c ON b.MaKH = c.MaKH
    ORDER BY b.NgayDat DESC
    LIMIT 6
");

// Lấy thống kê theo trạng thái booking
$booking_status = $conn->query("
    SELECT TrangThai, COUNT(*) as count 
    FROM bookings 
    GROUP BY TrangThai
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Dashboard - Quản lý Tour</title>
<link rel="stylesheet" href="../assets/css/admin-common.css">
</head>
<body>
    <div class="main-content">
        <div class="dashboard-header">
            <h1>📊 Dashboard Quản lý Tour</h1>
            <p>Tổng quan hệ thống và thống kê hoạt động</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card tours">
                <div class="stat-number"><?= $total_tours ?></div>
                <div class="stat-label">Tổng số Tour</div>
            </div>
            <div class="stat-card customers">
                <div class="stat-number"><?= $total_customers ?></div>
                <div class="stat-label">Khách hàng</div>
            </div>
            <div class="stat-card bookings">
                <div class="stat-number"><?= $total_bookings ?></div>
                <div class="stat-label">Đơn đặt tour</div>
            </div>
            <div class="stat-card revenue">
                <div class="stat-number"><?= number_format($total_revenue, 0, ',', '.') ?>₫</div>
                <div class="stat-label">Doanh thu</div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>📋 Đơn đặt gần đây</h2>
            </div>
            <div class="section-content recent-bookings">
                <?php if ($recent_bookings->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Mã Booking</th>
                                <th>Khách hàng</th>
                                <th>Tour</th>
                                <th>Số lượng</th>
                                <th>Ngày đặt</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($booking = $recent_bookings->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $booking['MaBooking'] ?></td>
                                    <td><?= htmlspecialchars($booking['HoTen']) ?></td>
                                    <td><?= htmlspecialchars($booking['TenTour']) ?></td>
                                    <td><?= $booking['SoLuong'] ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($booking['NgayDat'])) ?></td>
                                    <td>
                                        <?php 
                                        $status_class = '';
                                        if ($booking['TrangThai'] == 'Đã xác nhận') $status_class = 'status-confirmed';
                                        elseif ($booking['TrangThai'] == 'Chờ xử lý') $status_class = 'status-pending';
                                        else $status_class = 'status-cancelled';
                                        ?>
                                        <span class="status-badge <?= $status_class ?>">
                                            <?= htmlspecialchars($booking['TrangThai']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <p>Chưa có đơn đặt nào</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>⚡ Thao tác nhanh</h2>
            </div>
            <div class="section-content">
                <div class="quick-actions">
                    <a href="tour/tours.php" class="action-btn">
                        📋 Quản lý Tour
                    </a>
                    <a href="booking/bookings.php" class="action-btn">
                        📊 Quản lý Đặt tour
                    </a>
                    <a href="user/users.php" class="action-btn">
                        👥 Quản lý Khách hàng
                    </a>
                    <a href="tour/add_tour.php" class="action-btn">
                        ➕ Thêm Tour mới
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
