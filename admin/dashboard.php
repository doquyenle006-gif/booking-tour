<?php
session_start();
if (empty($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Dashboard</title>
<style>
body {
    font-family:'Arial',sans-serif;
    background:#f0f2f5;
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.card {
    background:#fff;
    padding:40px;
    border-radius:10px;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
    text-align:center;
}
h1 {
    color:#333;
    margin-bottom:30px;
}
a {
    display:inline-block;
    padding:12px 20px;
    background:#dc3545;
    color:#fff;
    border-radius:6px;
    text-decoration:none;
    transition: background 0.3s;
}
a:hover {
    background:#a71d2a;
}
</style>
</head>
<body>
<div class="card">
    <h1>Chào mừng bạn đã vào Dashboard!</h1>
    <a href="logout.php">Đăng xuất</a>
</div>
</body>
</html>
