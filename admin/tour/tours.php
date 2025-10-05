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

/* Control bar for search and add button */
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

.control-bar .add-button {
    background-color: #27ae60;
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.control-bar .add-button:hover {
    background-color: #219a52;
    transform: translateY(-2px);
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

tr:hover {
    background: #f8f9fa;
}

img {
    width: 70px;
    height: 50px;
    object-fit: cover;
    border-radius: 6px;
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
                            <td colspan="8">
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
