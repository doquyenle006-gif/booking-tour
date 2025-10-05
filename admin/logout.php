<?php
// PHẢI NGAY DÒNG ĐẦU TIÊN, không có khoảng trắng trước
session_start();
session_unset();   // Xóa tất cả session
session_destroy(); // Hủy session
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Đăng xuất</title>
<!-- Chuyển về login.php sau 3 giây -->
<meta http-equiv="refresh" content="3;url=login.php">
<style>
body {
    font-family:'Arial',sans-serif;
    background:#f0f2f5;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}
.card {
    background:#fff;
    padding:40px;
    border-radius:10px;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
    text-align:center;
}
h2 { color:#333; margin-bottom:20px; }
p { color:#555; }
a { color:#007bff; text-decoration:none; }
a:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="card">
<h2>Bạn đã đăng xuất!</h2>
<p>Chuyển về trang đăng nhập trong 3 giây...</p>
<a href="login.php">Click vào đây nếu không tự chuyển</a>
</div>
</body>
</html>
