<?php
include '../includes/sidebar.php'; // Bao gồm sidebar
include "../../config/database.php";

$keyword = $_GET['keyword'] ?? '';
$sql = "SELECT * FROM tour";
if (!empty($keyword)) {
    $sql .= " WHERE TenTour LIKE '%$keyword%' OR DiaDiem LIKE '%$keyword%'";
}
$sql .= " ORDER BY MaTour ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách Tour</title>
<link rel="stylesheet" href="../../assets/css/admin-tours.css">
</head>
<body>
<div class="main-content">
    <div class="page-header">
        <h2>📋 Quản lý Tour</h2>
        <p>Danh sách và quản lý các tour du lịch</p>
    </div>

    <div class="container">
        <div class="section-header">
            <h3>📊 Danh sách Tour</h3>
        </div>
        <div class="section-content">
            <div class="control-bar">
                <form method="GET" class="search-form">
                    <input type="text" name="keyword" placeholder="Tìm kiếm tên tour hoặc địa điểm..." value="<?= htmlspecialchars($keyword) ?>">
                    <button type="submit">🔍 Tìm kiếm</button>
                </form>
                <a href="add_tour.php" class="add-button">➕ Thêm Tour mới</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Mã Tour</th>
                        <th>Tên Tour</th>
                        <th>Địa điểm</th>
                        <th>Giá</th>
                        <th>Ngày khởi hành</th>
                        <th>Ngày kết thúc</th>
                        <th>Hướng dẫn viên</th>
                        <th>Ảnh</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['MaTour'] ?></td>
                                <td><?= htmlspecialchars($row['TenTour']) ?></td>
                                <td><?= htmlspecialchars($row['DiaDiem']) ?></td>
                                <td><?= number_format($row['Gia'], 0, ',', '.') ?>₫</td>
                                <td><?= date('d/m/Y', strtotime($row['NgayKhoiHanh'])) ?></td>
                                <td><?= date('d/m/Y', strtotime($row['NgayKetThuc'])) ?></td>
                                <td><?= htmlspecialchars($row['HuongDanVien']) ?></td>
                                <td>
                                    <?php if(!empty($row['hinhAnh'])): ?>
                                        <img src="../../assets/images/<?= htmlspecialchars($row['hinhAnh']) ?>" alt="<?= htmlspecialchars($row['TenTour']) ?>">
                                    <?php else: ?>
                                        <span style="color: #7f8c8d;">Chưa có ảnh</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-links">
                                        <a class="action-link edit" href="update_tour.php?id=<?= $row['MaTour'] ?>">✏️ Sửa</a>
                                        <a class="action-link delete" href="delete_tour.php?id=<?= $row['MaTour'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa tour này?')">🗑️ Xóa</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <p>📭 Chưa có tour nào trong hệ thống</p>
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
