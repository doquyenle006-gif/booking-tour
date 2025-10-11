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
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f8f9fa;
    margin: 0;
    display: flex;
    height: 100vh;
    overflow: hidden;
}

.main-content {
    flex-grow: 1;
    padding: 20px;
    overflow-y: auto;
}

.dashboard-header {
    margin-bottom: 30px;
}

.dashboard-header h1 {
    color: #2c3e50;
    margin-bottom: 10px;
    font-size: 28px;
}

.dashboard-header p {
    color: #7f8c8d;
    font-size: 16px;
}

/* Statistics Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-left: 4px solid;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.stat-card.tours {
    border-left-color: #3498db;
}

.stat-card.customers {
    border-left-color: #2ecc71;
}

.stat-card.bookings {
    border-left-color: #e74c3c;
}

.stat-card.revenue {
    border-left-color: #f39c12;
}

.stat-number {
    font-size: 36px;
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 10px;
}

.stat-label {
    font-size: 16px;
    color: #7f8c8d;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Dashboard Sections */
.dashboard-section {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    overflow: hidden;
}

.section-header {
    background: #34495e;
    color: white;
    padding: 20px;
    margin: 0;
}

.section-header h2 {
    margin: 0;
    font-size: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-content {
    padding: 20px;
}

/* Recent Bookings Table */
.recent-bookings table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.recent-bookings th,
.recent-bookings td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ecf0f1;
}

.recent-bookings th {
    background: #f8f9fa;
    color: #2c3e50;
    font-weight: 600;
}

.recent-bookings tr:hover {
    background: #f8f9fa;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-confirmed {
    background: #d4edda;
    color: #155724;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

/* Quick Actions */
.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.action-btn {
    background: white;
    border: 2px solid #3498db;
    color: #3498db;
    padding: 15px;
    border-radius: 8px;
    text-decoration: none;
    text-align: center;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.action-btn:hover {
    background: #3498db;
    color: white;
    transform: translateY(-2px);
}

/* Responsive Design */
@media (max-width: 768px) {
    body {
        padding-left: 0;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .quick-actions {
        grid-template-columns: 1fr;
    }
}

.empty-state {
    text-align: center;
    padding: 40px;
    color: #7f8c8d;
}

.empty-state p {
    font-size: 16px;
    margin-bottom: 0;
}
</style>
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
                        👥 Quản lý Người dùng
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
