
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/function.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$currentPage = $_GET['page'] ?? 'profile';
$msg = '';
$msgType = '';

// Handle profile updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $currentPage === 'profile') {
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
            } else {
                $msg = 'Có lỗi xảy ra khi cập nhật thông tin. Vui lòng thử lại.';
                $msgType = 'error';
            }
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $currentPage === 'password') {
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

// Handle booking cancellation
if (isset($_POST['cancel_booking'])) {
    $bookingId = (int)$_POST['booking_id'];
    
    // Verify that the booking belongs to the current user
    $verifyQuery = $conn->prepare("SELECT MaBooking FROM bookings WHERE MaBooking = ? AND MaKH = ?");
    $verifyQuery->bind_param("ii", $bookingId, $userId);
    $verifyQuery->execute();
    $isValid = $verifyQuery->get_result()->num_rows > 0;
    
    if ($isValid) {
        $cancelQuery = $conn->prepare("UPDATE bookings SET TrangThai = 'Đã hủy' WHERE MaBooking = ?");
        $cancelQuery->bind_param("i", $bookingId);
        
        if ($cancelQuery->execute()) {
            $msg = 'Hủy đặt tour thành công!';
            $msgType = 'success';
        } else {
            $msg = 'Có lỗi xảy ra khi hủy đặt tour. Vui lòng thử lại.';
            $msgType = 'error';
        }
    } else {
        $msg = 'Không tìm thấy đơn đặt hoặc bạn không có quyền hủy đơn này.';
        $msgType = 'error';
    }
}

// Handle booking modification
if (isset($_POST['update_booking'])) {
    $bookingId = (int)$_POST['booking_id'];
    $newQuantity = (int)$_POST['quantity'];
    
    // Verify that the booking belongs to the current user
    $verifyQuery = $conn->prepare("SELECT MaBooking FROM bookings WHERE MaBooking = ? AND MaKH = ?");
    $verifyQuery->bind_param("ii", $bookingId, $userId);
    $verifyQuery->execute();
    $isValid = $verifyQuery->get_result()->num_rows > 0;
    
    if ($isValid && $newQuantity > 0) {
        $updateQuery = $conn->prepare("UPDATE bookings SET SoLuong = ? WHERE MaBooking = ?");
        $updateQuery->bind_param("ii", $newQuantity, $bookingId);
        
        if ($updateQuery->execute()) {
            $msg = 'Cập nhật số lượng thành công!';
            $msgType = 'success';
        } else {
            $msg = 'Có lỗi xảy ra khi cập nhật số lượng. Vui lòng thử lại.';
            $msgType = 'error';
        }
    } else {
        $msg = 'Số lượng không hợp lệ hoặc bạn không có quyền sửa đơn này.';
        $msgType = 'error';
    }
}

// Get user data
$userQuery = $conn->prepare("SELECT MaKH, HoTen, Email, SoDienThoai FROM users WHERE MaKH = ?");
$userQuery->bind_param("i", $userId);
$userQuery->execute();
$user = $userQuery->get_result()->fetch_assoc();

// Get user's bookings with tour details
$bookingsQuery = $conn->prepare("
    SELECT b.MaBooking, b.NgayDat, b.SoLuong, b.TrangThai,
           t.MaTour, t.TenTour, t.DiaDiem, t.Gia, t.NgayKhoiHanh, t.NgayKetThuc, t.hinhAnh
    FROM bookings b
    LEFT JOIN tour t ON b.MaTour = t.MaTour
    WHERE b.MaKH = ?
    ORDER BY b.NgayDat DESC
");
$bookingsQuery->bind_param("i", $userId);
$bookingsQuery->execute();
$bookings = $bookingsQuery->get_result();

require_once __DIR__ . '/../includes/header.php';
?>
<style>
.dashboard-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

.dashboard-header {
    margin-bottom: 40px;
}

.dashboard-title {
    font-size: 32px;
    font-weight: 600;
    color: #222;
    margin-bottom: 8px;
}

.dashboard-subtitle {
    font-size: 16px;
    color: #717171;
}

.dashboard-content {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 40px;
    align-items: start;
}

/* Sidebar Styles */
.dashboard-sidebar {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
    position: sticky;
    top: 100px;
}

.user-info-sidebar {
    text-align: center;
    margin-bottom: 24px;
    padding-bottom: 24px;
    border-bottom: 1px solid #f0f0f0;
}

.user-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    border: 4px solid white;
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}

.user-avatar span {
    font-size: 32px;
    color: white;
}

.user-name-sidebar {
    font-size: 18px;
    font-weight: 600;
    color: #222;
    margin-bottom: 4px;
}

.user-email-sidebar {
    font-size: 14px;
    color: #717171;
}

.sidebar-nav {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.sidebar-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 10px;
    color: #717171;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
}

.sidebar-item:hover {
    background: #f7f7f7;
    color: #222;
}

.sidebar-item.active {
    background: #FF385C;
    color: white;
}

.sidebar-icon {
    font-size: 18px;
    width: 20px;
    text-align: center;
}

/* Main Content Styles */
.dashboard-main {
    min-height: 600px;
}

.dashboard-card {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
}

.card-title {
    font-size: 24px;
    font-weight: 600;
    color: #222;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 2px solid #f0f0f0;
}

/* Profile Form Styles */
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

/* Booking History Styles */
.booking-list {
    display: grid;
    gap: 20px;
}

.booking-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border: 1px solid #e0e0e0;
}

.booking-header-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
    gap: 16px;
}

.booking-image {
    width: 100px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
    flex-shrink: 0;
}

.booking-info {
    flex-grow: 1;
}

.booking-tour-name {
    font-size: 16px;
    font-weight: 600;
    color: #222;
    margin-bottom: 6px;
}

.booking-location {
    font-size: 13px;
    color: #717171;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.booking-dates {
    font-size: 13px;
    color: #717171;
    display: flex;
    align-items: center;
    gap: 6px;
}

.booking-price {
    font-size: 16px;
    font-weight: 600;
    color: #FF385C;
}

.booking-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 12px;
    margin-bottom: 16px;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 8px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.detail-label {
    font-size: 11px;
    color: #717171;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.detail-value {
    font-size: 13px;
    color: #222;
    font-weight: 500;
}

.status-badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-confirmed {
    background: #d4edda;
    color: #155724;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

.booking-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-primary:hover {
    background: #5a6fd8;
}

.btn-danger {
    background: #e74c3c;
    color: white;
}

.btn-danger:hover {
    background: #c0392b;
}

.btn-secondary {
    background: #95a5a6;
    color: white;
}

.btn-secondary:hover {
    background: #7f8c8d;
}

.quantity-form {
    display: flex;
    align-items: center;
    gap: 6px;
}

.quantity-input {
    width: 50px;
    padding: 4px 6px;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    font-size: 11px;
    text-align: center;
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #717171;
}

.empty-state-icon {
    font-size: 48px;
    margin-bottom: 16px;
    opacity: 0.5;
}

.empty-state-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 8px;
    color: #b0b0b0;
}

.empty-state-text {
    font-size: 13px;
    margin-bottom: 16px;
}

.btn-explore {
    background: #FF385C;
    color: white;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    font-size: 13px;
    display: inline-block;
}

.btn-explore:hover {
    background: #e31c5f;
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
    .dashboard-content {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .dashboard-sidebar {
        position: static;
    }
    
    .sidebar-nav {
        flex-direction: row;
        overflow-x: auto;
        padding-bottom: 8px;
    }
    
    .sidebar-item {
        white-space: nowrap;
        flex-shrink: 0;
    }
    
    .dashboard-title {
        font-size: 24px;
    }
    
    .dashboard-card {
        padding: 24px;
    }
    
    .booking-header-row {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .booking-image {
        width: 100%;
        height: 120px;
    }
    
    .booking-details {
        grid-template-columns: 1fr;
    }
    
    .booking-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
    
    .quantity-form {
        width: 100%;
        justify-content: space-between;
    }
}
</style>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1 class="dashboard-title">Tài khoản của tôi</h1>
        <div class="dashboard-subtitle">Quản lý thông tin cá nhân và lịch sử đặt tour</div>
    </div>
    
    <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType === 'success' ? 'success' : 'error' ?>">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>
    
    <div class="dashboard-content">
        <!-- Sidebar Navigation -->
        <div class="dashboard-sidebar">
            <div class="user-info-sidebar">
                <div class="user-avatar">
                    <span>👤</span>
                </div>
                <div class="user-name-sidebar"><?= htmlspecialchars($user['HoTen']) ?></div>
                <div class="user-email-sidebar"><?= htmlspecialchars($user['Email']) ?></div>
            </div>
            
            <nav class="sidebar-nav">
                <a href="?page=profile" class="sidebar-item <?= $currentPage === 'profile' ? 'active' : '' ?>">
                    <span class="sidebar-icon">👤</span>
                    <span>Thông tin cá nhân</span>
                </a>
                <a href="?page=bookings" class="sidebar-item <?= $currentPage === 'bookings' ? 'active' : '' ?>">
                    <span class="sidebar-icon">📋</span>
                    <span>Lịch sử đặt tour</span>
                </a>
                <a href="?page=password" class="sidebar-item <?= $currentPage === 'password' ? 'active' : '' ?>">
                    <span class="sidebar-icon">🔒</span>
                    <span>Đổi mật khẩu</span>
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="dashboard-main">
            <?php if ($currentPage === 'profile'): ?>
                <!-- Profile Information -->
                <div class="dashboard-card">
                    <h3 class="card-title">Thông tin cá nhân</h3>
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
                </div>
                
            <?php elseif ($currentPage === 'password'): ?>
                <!-- Change Password -->
                <div class="dashboard-card">
                    <h3 class="card-title">Đổi mật khẩu</h3>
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
                </div>
                
            <?php elseif ($currentPage === 'bookings'): ?>
                <!-- Booking History -->
                <div class="dashboard-card">
                    <h3 class="card-title">Lịch sử đặt tour</h3>
                    <div class="booking-list">
                        <?php if ($bookings->num_rows > 0): ?>
                            <?php while($booking = $bookings->fetch_assoc()): ?>
                                <div class="booking-card">
                                    <div class="booking-header-row">
                                        <img src="<?= '../assets/images/'.htmlspecialchars($booking['hinhAnh']) ?>"
                                             alt="<?= htmlspecialchars($booking['TenTour']) ?>"
                                             class="booking-image">
                                        <div class="booking-info">
                                            <h4 class="booking-tour-name"><?= htmlspecialchars($booking['TenTour']) ?></h4>
                                            <div class="booking-location">
                                                <span>📍</span>
                                                <span><?= htmlspecialchars($booking['DiaDiem']) ?></span>
                                            </div>
                                            <div class="booking-dates">
                                                <span>📅</span>
                                                <span><?= date('d/m/Y', strtotime($booking['NgayKhoiHanh'])) ?> - <?= date('d/m/Y', strtotime($booking['NgayKetThuc'])) ?></span>
                                            </div>
                                        </div>
                                        <div class="booking-price">
                                            <?= formatPrice($booking['Gia'] * $booking['SoLuong']) ?>
                                        </div>
                                    </div>
                                    
                                    <div class="booking-details">
                                        <div class="detail-item">
                                            <span class="detail-label">Mã đặt tour</span>
                                            <span class="detail-value">#<?= $booking['MaBooking'] ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Ngày đặt</span>
                                            <span class="detail-value"><?= date('d/m/Y H:i', strtotime($booking['NgayDat'])) ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Số lượng</span>
                                            <span class="detail-value"><?= $booking['SoLuong'] ?> khách</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Trạng thái</span>
                                            <span class="status-badge <?=
                                                $booking['TrangThai'] == 'Đã xác nhận' ? 'status-confirmed' :
                                                ($booking['TrangThai'] == 'Chờ xử lý' ? 'status-pending' : 'status-cancelled')
                                            ?>">
                                                <?= htmlspecialchars($booking['TrangThai']) ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <?php if ($booking['TrangThai'] != 'Đã hủy'): ?>
                                        <div class="booking-actions">
                                            <a href="tour_detail.php?id=<?= $booking['MaTour'] ?>" class="btn btn-secondary">
                                                <span>👁️</span>
                                                <span>Xem tour</span>
                                            </a>
                                            
                                            <form method="POST" class="quantity-form" onsubmit="return confirm('Bạn có chắc chắn muốn cập nhật số lượng?')">
                                                <input type="hidden" name="booking_id" value="<?= $booking['MaBooking'] ?>">
                                                <label for="quantity_<?= $booking['MaBooking'] ?>">Số lượng:</label>
                                                <input type="number" id="quantity_<?= $booking['MaBooking'] ?>" name="quantity"
                                                       class="quantity-input" value="<?= $booking['SoLuong'] ?>" min="1" max="10">
                                                <button type="submit" name="update_booking" class="btn btn-primary">
                                                    <span>✏️</span>
                                                    <span>Cập nhật</span>
                                                </button>
                                            </form>
                                            
                                            <form method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đặt tour này?')">
                                                <input type="hidden" name="booking_id" value="<?= $booking['MaBooking'] ?>">
                                                <button type="submit" name="cancel_booking" class="btn btn-danger">
                                                    <span>❌</span>
                                                    <span>Hủy đặt</span>
                                                </button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <div class="empty-state-icon">📋</div>
                                <div class="empty-state-title">Chưa có đơn đặt nào</div>
                                <div class="empty-state-text">Bạn chưa đặt tour nào. Hãy khám phá và đặt tour đầu tiên của bạn!</div>
                                <a href="index.php" class="btn-explore">Khám phá tour ngay</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>