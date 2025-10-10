<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../config/database.php");

// Check if this is an AJAX request
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

// Nếu đã đăng nhập, chuyển hướng về trang chủ
if (!empty($_SESSION['user_id'])) {
    if ($isAjax) {
        echo "SUCCESS";
        exit;
    } else {
        header("Location: index.php");
        exit;
    }
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Lấy và làm sạch dữ liệu đầu vào
    $email = trim($_POST['email'] ?? '');
    $input_pass = $_POST['password'] ?? '';

    if (empty($email) || empty($input_pass)) {
        $msg = 'Vui lòng nhập đầy đủ email và mật khẩu.';
    } else {
        // 2. Chuẩn bị câu lệnh truy vấn (Sử dụng Prepared Statements để tránh SQL Injection)
        // Tìm người dùng theo email trong bảng customers
        $stmt = $conn->prepare("SELECT MaKH, HoTen, Email, MatKhau FROM customers WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // 3. Xác minh mật khẩu (Basic authentication - không hash)
            if ($input_pass === $user['MatKhau']) {
                // Đăng nhập thành công
                $_SESSION['user_id']   = $user['MaKH'];
                $_SESSION['username'] = $user['HoTen'];
                $_SESSION['email']    = $user['Email'];
                
                if ($isAjax) {
                    echo "SUCCESS";
                } else {
                    header("Location: index.php");
                }
                exit;
            } else {
                // Mật khẩu không khớp
                $msg = 'Email hoặc mật khẩu không đúng.';
            }
        } else {
            // Không tìm thấy người dùng
            $msg = 'Email hoặc mật khẩu không đúng.';
        }

        // Đóng statement
        $stmt->close();
    }
}

// Nếu không phải là yêu cầu AJAX, thì hiển thị toàn bộ trang.
if (!$isAjax) {
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đăng nhập - Tour Du Lịch</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
/* Modern Login Styles */
.login-container {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.login-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    padding: 40px;
    width: 100%;
    max-width: 400px;
    position: relative;
    overflow: hidden;
}

.login-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
}

.login-header {
    text-align: center;
    margin-bottom: 30px;
}

.login-header h2 {
    color: #2d3748;
    margin-bottom: 8px;
    font-size: 28px;
    font-weight: 600;
}

.login-header p {
    color: #718096;
    font-size: 14px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #4a5568;
    font-weight: 500;
    font-size: 14px;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 14px;
    transition: all 0.3s ease;
    background: #f8fafc;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    background: white;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.btn-login {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

.login-footer {
    text-align: center;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
}

.login-footer a {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
}

.login-footer a:hover {
    text-decoration: underline;
}

.alert {
    background: #fed7d7;
    color: #c53030;
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 20px;
    border-left: 4px solid #fc8181;
    font-size: 14px;
}

@media (max-width: 480px) {
    .login-card {
        padding: 30px 20px;
    }
}
</style>
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h2>Đăng nhập</h2>
            <p>Chào mừng bạn trở lại</p>
        </div>
        
        <?php if ($msg): ?>
            <div class="alert"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        
        <form method="POST" novalidate>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" required
                       placeholder="Nhập email của bạn" value="<?= htmlspecialchars($email ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" class="form-control" required
                       placeholder="Nhập mật khẩu">
            </div>
            
            <button type="submit" class="btn-login">Đăng nhập</button>
        </form>
        
        <div class="login-footer">
            <p>Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
        </div>
    </div>
</div>
</body>
</html>
<?php
}
?>