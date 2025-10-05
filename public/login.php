<?php
session_start();

// Thiết lập thông tin kết nối CSDL (Cơ sở dữ liệu)
// BẠN CẦN THAY THẾ CÁC GIÁ TRỊ NÀY BẰNG THÔNG TIN THỰC TẾ CỦA MÌNH
$servername = "localhost";
$username   = "root"; // Tên người dùng CSDL của bạn
$password   = "";     // Mật khẩu CSDL của bạn
$dbname     = "project_tour"; // Tên cơ sở dữ liệu của bạn

// Nếu đã đăng nhập, chuyển hướng về trang chủ
if (!empty($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Lấy và làm sạch dữ liệu đầu vào
    $identifier = trim($_POST['email'] ?? ''); // Có thể là email hoặc tên đăng nhập
    $input_pass = $_POST['password'] ?? ''; // Mật khẩu chưa qua xử lý

    if (empty($identifier) || empty($input_pass)) {
        $msg = 'Vui lòng nhập đầy đủ email/tên và mật khẩu.';
    } else {
        // 2. Kết nối CSDL
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Kiểm tra kết nối
        if ($conn->connect_error) {
            die("Kết nối thất bại: " . $conn->connect_error);
        }

        // 3. Chuẩn bị câu lệnh truy vấn (Sử dụng Prepared Statements để tránh SQL Injection)
        // Tìm người dùng theo email HOẶC tên đăng nhập (giả sử cột 'email' và 'username' có trong bảng 'users')
        $stmt = $conn->prepare("SELECT user_id, username, password_hash FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $identifier, $identifier);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // 4. Xác minh mật khẩu đã băm (Hashing)
            // LƯU Ý: 'password_hash' là tên cột chứa mật khẩu đã băm trong CSDL
            if (password_verify($input_pass, $user['password_hash'])) {
                // Đăng nhập thành công
                $_SESSION['user_id']   = $user['user_id'];
                $_SESSION['username'] = $user['username']; 
                
                // Chuyển hướng về trang chủ
                header("Location: index.php");
                exit;
            } else {
                // Mật khẩu không khớp
                $msg = 'Email/Tên đăng nhập hoặc mật khẩu không đúng.';
            }
        } else {
            // Không tìm thấy người dùng
            $msg = 'Email/Tên đăng nhập hoặc mật khẩu không đúng.';
        }

        // Đóng kết nối và statement
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đăng nhập</title>
<style>
/* Giữ nguyên phần CSS */
body {
    font-family: Arial, sans-serif;
    background: url('../assets/images/background.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.container {
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    width: 350px;
}
h2 { text-align:center; margin-bottom:20px; }
input { width:100%; padding:8px; margin:8px 0; box-sizing: border-box; }
button { width:100%; padding:10px; background:#007bff; color:#fff; border:none; border-radius:5px; cursor:pointer; }
button:hover { background:#0056b3; }
.alert {
    background: #f8d7da;
    color: #721c24;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 5px;
    text-align: center;
}
</style>
</head>
<body>
<div class="container">
    <h2>Đăng nhập</h2>
    <?php if ($msg): ?>
        <div class="alert"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <form method="POST" novalidate>
        <label>Email hoặc tên:</label>
        <input type="text" name="email" required value="<?= htmlspecialchars($identifier ?? '') ?>">

        <label>Mật khẩu:</label>
        <input type="password" name="password" required>

        <button type="submit">Đăng nhập</button>
    </form>
</div>
</body>
</html>