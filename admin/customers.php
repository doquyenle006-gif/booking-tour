<?php
session_start();

// Giả lập admin
if (!isset($_SESSION['admin'])) $_SESSION['admin'] = true;

include("../config/database.php");
$res = $conn->query("SELECT * FROM customers ORDER BY NgayTao DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Danh sách Khách hàng</title>
<style>
    * {
        box-sizing: border-box;
    }

    html, body {
        margin: 0;
        padding: 0;
        height: 100%;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Ảnh nền nổi bật */
    body::before {
        content: "";
        position: fixed;
        top: 0; left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(
            rgba(0, 0, 0, 0.2),
            rgba(0, 0, 0, 0.3)
        ),
        url('../assets/images/download.jpg') no-repeat center center fixed;
        background-size: cover;
        filter: brightness(1.15); /* Làm ảnh sáng hơn */
        z-index: -1;
    }

    .container {
        padding: 60px 20px;
        text-align: center;
        color: white;
    }

    h1 {
        font-size: 38px;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .highlight {
        width: 160px;
        height: 5px;
        background-color: #f1c40f;
        margin: 0 auto 40px auto;
        border-radius: 3px;
    }

    table {
        width: 95%;
        max-width: 1100px;
        margin: 0 auto;
        border-collapse: collapse;
        background: rgba(255, 255, 255, 0.96);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 0 30px rgba(0,0,0,0.4);
        color: #000;
    }

    th, td {
        padding: 15px;
        border: 1px solid #ddd;
        text-align: center;
        font-size: 15px;
    }

    th {
        background-color: #007bff;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #ececec;
    }

    @media (max-width: 768px) {
        h1 {
            font-size: 28px;
        }

        th, td {
            font-size: 13px;
            padding: 10px;
        }

        .highlight {
            width: 100px;
        }

        table {
            width: 100%;
        }
    }
</style>
</head>
<body>
    <div class="container">
        <h1>Danh sách khách hàng</h1>
        <div class="highlight"></div>

        <table>
            <tr>
                <th>Mã KH</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Ngày tạo</th>
            </tr>
            <?php if ($res->num_rows > 0): ?>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['MaKH'] ?></td>
                        <td><?= htmlspecialchars($r['HoTen']) ?></td>
                        <td><?= htmlspecialchars($r['Email']) ?></td>
                        <td><?= htmlspecialchars($r['SoDienThoai']) ?></td>
                        <td><?= $r['NgayTao'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Chưa có khách hàng nào.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
