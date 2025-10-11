<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/function.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$msg = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validate inputs
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $msg = 'Vui lòng điền đầy đủ tất cả các trường.';
        $msgType = 'error';
    } elseif ($newPassword !== $confirmPassword) {
        $msg = 'Mật khẩu mới và xác nhận mật khẩu không khớp.';
        $msgType = 'error';
    } elseif (strlen($newPassword) < 6) {
        $msg = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
        $msgType = 'error';
    } else {
        // Get current user password
        $userQuery = $conn->prepare("SELECT MatKhau FROM users WHERE MaKH = ?");
        $userQuery->bind_param("i", $userId);
        $userQuery->execute();
        $user = $userQuery->get_result()->fetch_assoc();
        
        // Verify current password (plain text comparison as per existing system)
        if ($currentPassword === $user['MatKhau']) {
            // Update password (storing in plain text as per existing system)
            $updateQuery = $conn->prepare("UPDATE users SET MatKhau = ? WHERE MaKH = ?");
            $updateQuery->bind_param("si", $newPassword, $userId);
            
            if ($updateQuery->execute()) {
                $msg = 'Đổi mật khẩu thành công!';
                $msgType = 'success';
                
                // Clear form fields
                $_POST = array();
            } else {
                $msg = 'Có lỗi xảy ra khi đổi mật khẩu. Vui lòng thử lại.';
                $msgType = 'error';
            }
        } else {
            $msg = 'Mật khẩu hiện tại không đúng.';
            $msgType = 'error';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<style>
.password-container {
    max-width: 500px;
    margin: 0 auto;
    padding: 40px 20px;
}

.password-header {
    margin-bottom: 40px;
    text-align: center;
}

.password-title {
    font-size: 32px;
    font-weight: 600;
    color: #222;
    margin-bottom: 8px;
}

.password-subtitle {
    font-size: 16px;
    color: #717171;
}

.password-card {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
}

.password-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    border: 4px solid white;
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}

.password-icon span {
    font-size: 32px;
    color: white;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #222;
    font-weight: 500;
    font-size: 14px;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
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

.btn-primary {
    width: 100%;
    padding: 14px;
    background: #667eea;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
}

.btn-primary:hover {
    background: #5a6fd8;
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    padding: 12px 20px;
    border-radius: 8px;
    transition: background-color 0.2s;
    margin-top: 20px;
}

.btn-back:hover {
    background: #f7f7f7;
}

.alert {
    padding: 16px;
    border-radius: 10px;
    margin-bottom: 24px;
    font-size: 14px;
    border-left: 4px solid;
}

.alert-success {
    background: #c6f6d5;
    color: #276749;
    border-left-color: #68d391;
}

.alert-error {
    background: #fed7d7;
    color: #c53030;
    border-left-color: #fc8181;
}

.password-strength {
    margin-top: 8px;
    font-size: 12px;
    color: #717171;
}

.password-requirements {
    background: #f8f9fa;
    padding: 16px;
    border-radius: 8px;
    margin-top: 20px;
    font-size: 12px;
    color: #717171;
}

.password-requirements h4 {
    margin: 0 0 8px 0;
    font-size: 14px;
    color: #222;
}

.password-requirements ul {
    margin: 0;
    padding-left: 16px;
}

.password-requirements li {
    margin-bottom: 4px;
}

@media (max-width: 768px) {
    .password-container {
        padding: 20px 16px;
    }
    
    .password-title {
        font-size: 24px;
    }
    
    .password-card {
        padding: 24px;
    }
}
</style>

<div class="password-container">
    <div class="password-header">
        <h1 class="password-title">Đổi mật khẩu</h1>
        <div class="password-subtitle">Cập nhật mật khẩu tài khoản của bạn</div>
    </div>
    
    <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType === 'success' ? 'success' : 'error' ?>">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>
    
    <div class="password-card">
        <div class="password-icon">
            <span>🔒</span>
        </div>
        
        <form method="POST">
            <div class="form-group">
                <label for="current_password">Mật khẩu hiện tại</label>
                <input type="password" id="current_password" name="current_password" 
                       class="form-control" required placeholder="Nhập mật khẩu hiện tại">
            </div>
            
            <div class="form-group">
                <label for="new_password">Mật khẩu mới</label>
                <input type="password" id="new_password" name="new_password" 
                       class="form-control" required placeholder="Nhập mật khẩu mới">
                <div class="password-strength">Mật khẩu phải có ít nhất 6 ký tự</div>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Xác nhận mật khẩu mới</label>
                <input type="password" id="confirm_password" name="confirm_password" 
                       class="form-control" required placeholder="Nhập lại mật khẩu mới">
            </div>
            
            <button type="submit" class="btn-primary">Đổi mật khẩu</button>
        </form>
        
        <div class="password-requirements">
            <h4>Yêu cầu mật khẩu:</h4>
            <ul>
                <li>Mật khẩu phải có ít nhất 6 ký tự</li>
                <li>Nên sử dụng kết hợp chữ cái, số và ký tự đặc biệt</li>
                <li>Không sử dụng mật khẩu dễ đoán</li>
            </ul>
        </div>
        
        <a href="profile.php" class="btn-back">
            <span>←</span>
            <span>Quay lại trang cá nhân</span>
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>