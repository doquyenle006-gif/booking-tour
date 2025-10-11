<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Nếu đã login → chuyển sang dashboard
if (!empty($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

include("../config/database.php");

$error = '';
// Khi bấm nút đăng nhập
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);
    
    // Kiểm tra thông tin đăng nhập với bảng users và quyền admin
    $stmt = $conn->prepare("SELECT MaKH, HoTen, Email, MatKhau, Quyen FROM users WHERE Email = ? AND Quyen = 'admin'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // Kiểm tra mật khẩu (hiện tại lưu plain text)
        if ($password === $user['MatKhau']) {
            // Đăng nhập thành công
            $_SESSION['admin'] = true;
            $_SESSION['admin_id'] = $user['MaKH'];
            $_SESSION['admin_name'] = $user['HoTen'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Email hoặc mật khẩu không đúng!";
        }
    } else {
        $error = "Email hoặc mật khẩu không đúng!";
    }
    
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Đăng nhập Admin</title>
<style>
body {
    font-family: 'Arial', sans-serif;
    background: linear-gradient(135deg, #74ebd5, #ACB6E5);
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.box {
    background:#fff;
    padding:40px;
    width:350px;
    border-radius:10px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
    text-align:center;
}
h2 {
    margin-bottom:30px;
    color:#333;
}
input {
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:16px;
}
button {
    width:100%;
    padding:12px;
    margin-top:10px;
    background:#007bff;
    color:#fff;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
    transition: background 0.3s;
}
button:hover {
    background:#0056b3;
}
</style>
</head>
<body>
<div class="box">
  <h2>Đăng nhập Admin</h2>
  <?php if (!empty($error)): ?>
    <div style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #ffcccc;">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>
  <form method="post">
    <input type="text" name="username" placeholder="Tên đăng nhập" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
    <input type="password" name="password" placeholder="Mật khẩu">
    <button type="submit">Đăng nhập</button>
  </form>
</div>
</body>
</html>
