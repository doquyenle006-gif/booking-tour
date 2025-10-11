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

// Get user data
$userQuery = $conn->prepare("SELECT MaKH, HoTen, Email, SoDienThoai FROM users WHERE MaKH = ?");
$userQuery->bind_param("i", $userId);
$userQuery->execute();
$user = $userQuery->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    // Validate inputs
    if (empty($name) || empty($email)) {
        $msg = 'Vui lòng điền đầy đủ thông tin bắt buộc.';
        $msgType = 'error';
    } else {
        // Check if email is already taken by another user
        $checkEmail = $conn->prepare("SELECT MaKH FROM users WHERE Email = ? AND MaKH != ?");
        $checkEmail->bind_param("si", $email, $userId);
        $checkEmail->execute();
        $emailExists = $checkEmail->get_result()->num_rows > 0;
        
        if ($emailExists) {
            $msg = 'Email này đã được sử dụng bởi người dùng khác.';
            $msgType = 'error';
        } else {
            // Update user profile
            $updateQuery = $conn->prepare("UPDATE users SET HoTen = ?, Email = ?, SoDienThoai = ? WHERE MaKH = ?");
            $updateQuery->bind_param("sssi", $name, $email, $phone, $userId);
            
            if ($updateQuery->execute()) {
                $msg = 'Cập nhật thông tin thành công!';
                $msgType = 'success';
                $_SESSION['username'] = $name;
                // Refresh user data
                $user['HoTen'] = $name;
                $user['Email'] = $email;
                $user['SoDienThoai'] = $phone;
            } else {
                $msg = 'Có lỗi xảy ra khi cập nhật thông tin. Vui lòng thử lại.';
                $msgType = 'error';
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<style>
.profile-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 40px 20px;
}

.profile-header {
    margin-bottom: 40px;
    text-align: center;
}

.profile-title {
    font-size: 32px;
    font-weight: 600;
    color: #222;
    margin-bottom: 8px;
}

.profile-subtitle {
    font-size: 16px;
    color: #717171;
}

.profile-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: start;
}

.profile-card {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
}

.profile-card h3 {
    font-size: 20px;
    font-weight: 600;
    color: #222;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 2px solid #f0f0f0;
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
    border-color: #FF385C;
    background: white;
    box-shadow: 0 0 0 3px rgba(255, 56, 92, 0.1);
}

.btn-primary {
    background: #FF385C;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 8px;
}

.btn-primary:hover {
    background: #e31c5f;
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(255, 56, 92, 0.3);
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

.profile-avatar-large {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    border: 4px solid white;
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}

.avatar-icon-large {
    font-size: 32px;
    color: white;
}

.user-info {
    text-align: center;
    margin-bottom: 30px;
}

.user-name {
    font-size: 24px;
    font-weight: 600;
    color: #222;
    margin-bottom: 8px;
}

.user-email {
    font-size: 16px;
    color: #717171;
}

.info-grid {
    display: grid;
    gap: 16px;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
}

.info-label {
    color: #717171;
    font-size: 14px;
}

.info-value {
    color: #222;
    font-weight: 500;
}

@media (max-width: 768px) {
    .profile-content {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .profile-title {
        font-size: 24px;
    }
    
    .profile-card {
        padding: 24px;
    }
}
</style>

<div class="profile-container">
    <div class="profile-header">
        <h1 class="profile-title">Thông tin cá nhân</h1>
        <div class="profile-subtitle">Quản lý thông tin tài khoản của bạn</div>
    </div>
    
    <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType === 'success' ? 'success' : 'error' ?>">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>
    
    <div class="profile-content">
        <div class="profile-card">
            <h3>Thông tin tài khoản</h3>
            <div class="user-info">
                <div class="profile-avatar-large">
                    <span class="avatar-icon-large">👤</span>
                </div>
                <div class="user-name"><?= htmlspecialchars($user['HoTen']) ?></div>
                <div class="user-email"><?= htmlspecialchars($user['Email']) ?></div>
            </div>
            
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Mã khách hàng</span>
                    <span class="info-value">#<?= $user['MaKH'] ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Số điện thoại</span>
                    <span class="info-value"><?= htmlspecialchars($user['SoDienThoai'] ?: 'Chưa cập nhật') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tài khoản từ</span>
                    <span class="info-value">Thành viên</span>
                </div>
            </div>
        </div>
        
        <div class="profile-card">
            <h3>Cập nhật thông tin</h3>
            <form method="POST">
                <div class="form-group">
                    <label for="name">Họ và tên *</label>
                    <input type="text" id="name" name="name" class="form-control" 
                           value="<?= htmlspecialchars($user['HoTen']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" class="form-control" 
                           value="<?= htmlspecialchars($user['Email']) ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Số điện thoại</label>
                    <input type="tel" id="phone" name="phone" class="form-control" 
                           value="<?= htmlspecialchars($user['SoDienThoai'] ?? '') ?>" 
                           placeholder="Nhập số điện thoại">
                </div>
                
                <button type="submit" class="btn-primary">Cập nhật thông tin</button>
            </form>
            
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #f0f0f0;">
                <a href="change_password.php" class="btn-primary" style="background: #667eea; display: block; text-align: center; text-decoration: none;">
                    Đổi mật khẩu
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>