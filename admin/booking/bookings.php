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
      LEFT JOIN customers c ON b.MaKH = c.MaKH";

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

.page-header {
    margin-bottom: 30px;
}

.page-header h2 {
    color: #2c3e50;
    margin-bottom: 10px;
    font-size: 28px;
}

.page-header p {
    color: #7f8c8d;
    font-size: 16px;
}

/* Container */
.container {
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

.section-header h3 {
    margin: 0;
    font-size: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-content {
    padding: 20px;
}

/* Control bar for search */
.control-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding: 10px 0;
    border-bottom: 1px solid #ecf0f1;
}

.control-bar .search-form {
    display: flex;
    gap: 10px;
}

.control-bar .search-form input[type="text"] {
    padding: 10px 15px;
    border: 1px solid #bdc3c7;
    border-radius: 8px;
    font-size: 15px;
    width: 300px;
    transition: border-color 0.3s ease;
}

.control-bar .search-form input[type="text"]:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.control-bar .search-form button {
    background-color: #3498db;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
    transition: background-color 0.3s ease;
}

.control-bar .search-form button:hover {
    background-color: #2980b9;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ecf0f1;
}

th {
    background: #f8f9fa;
    color: #2c3e50;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 14px;
    letter-spacing: 0.5px;
}

/* Make status column wider to prevent text wrapping */
th:nth-child(6), td:nth-child(6) {
    min-width: 120px;
}

tr:hover {
    background: #f8f9fa;
}

.action-links {
    display: flex;
    gap: 15px;
}

.action-link {
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 0;
}

.action-link.edit {
    color: #3498db;
}

.action-link.edit:hover {
    color: #2980b9;
    transform: translateY(-1px);
}

.action-link.delete {
    color: #e74c3c;
}

.action-link.delete:hover {
    color: #c0392b;
    transform: translateY(-1px);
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

.empty-state {
    text-align: center;
    padding: 40px;
    color: #7f8c8d;
}

.empty-state p {
    font-size: 16px;
    margin-bottom: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
    body {
        padding-left: 0;
    }
    
    .control-bar {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .control-bar .search-form {
        width: 100%;
    }
    
    .control-bar .search-form input[type="text"] {
        width: 100%;
    }
    
    table {
        font-size: 14px;
    }
    
    th, td {
        padding: 8px;
    }
}
</style>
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
