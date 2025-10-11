<?php
include '../includes/sidebar.php'; // Bao gồm sidebar
// session_start() đã được gọi trong sidebar.php
// if (!isset($_SESSION['admin'])) header("Location: login.php"); // Đã được xử lý trong sidebar.php

include("../../config/database.php");

$keyword = $_GET['keyword'] ?? '';
$sql = "SELECT * FROM users WHERE Quyen = 'user'";
if (!empty($keyword)) {
    $sql .= " AND (HoTen LIKE '%$keyword%' OR Email LIKE '%$keyword%' OR SoDienThoai LIKE '%$keyword%')";
}
$sql .= " ORDER BY NgayTao DESC";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Danh sách Khách hàng</title>
<link rel="stylesheet" href="../../assets/css/admin-common.css">
</head>
<body>
    <div class="main-content">
        <div class="page-header">
            <h2>👥 Quản lý Khách hàng</h2>
            <p>Danh sách và quản lý thông tin khách hàng</p>
        </div>

        <div class="container">
            <div class="section-header">
                <h3>📊 Danh sách Khách hàng</h3>
            </div>
            <div class="section-content">
                <div class="control-bar">
                    <form method="GET" class="search-form">
                        <input type="text" name="keyword" placeholder="Tìm kiếm khách hàng..." value="<?= htmlspecialchars($keyword ?? '') ?>">
                        <button type="submit">🔍 Tìm kiếm</button>
                    </form>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Mã KH</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($res->num_rows > 0): ?>
                            <?php while ($r = $res->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $r['MaKH'] ?></td>
                                    <td><?= htmlspecialchars($r['HoTen']) ?></td>
                                    <td><?= htmlspecialchars($r['Email']) ?></td>
                                    <td><?= htmlspecialchars($r['SoDienThoai']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($r['NgayTao'])) ?></td>
                                    <td>
                                        <div class="action-links">
                                            <a class="action-link edit" href="update_user.php?id=<?= $r['MaKH'] ?>">✏️ Sửa</a>
                                            <a class="action-link delete" href="delete_user.php?id=<?= $r['MaKH'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng này?')">🗑️ Xóa</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <p>📭 Chưa có khách hàng nào trong hệ thống</p>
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
