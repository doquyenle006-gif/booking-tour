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
.booking-history-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 40px 20px;
}

.booking-header {
    margin-bottom: 40px;
    text-align: center;
}

.booking-title {
    font-size: 32px;
    font-weight: 600;
    color: #222;
    margin-bottom: 8px;
}

.booking-subtitle {
    font-size: 16px;
    color: #717171;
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

.booking-list {
    display: grid;
    gap: 20px;
}

.booking-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.booking-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}

.booking-header-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
    gap: 20px;
}

.booking-image {
    width: 120px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    flex-shrink: 0;
}

.booking-info {
    flex-grow: 1;
}

.booking-tour-name {
    font-size: 18px;
    font-weight: 600;
    color: #222;
    margin-bottom: 8px;
}

.booking-location {
    font-size: 14px;
    color: #717171;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.booking-dates {
    font-size: 14px;
    color: #717171;
    display: flex;
    align-items: center;
    gap: 6px;
}

.booking-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 20px;
    padding: 16px;
    background: #f8f9fa;
    border-radius: 8px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.detail-label {
    font-size: 12px;
    color: #717171;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.detail-value {
    font-size: 14px;
    color: #222;
    font-weight: 500;
}

.booking-price {
    font-size: 18px;
    font-weight: 600;
    color: #FF385C;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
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
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid #f0f0f0;
}

.btn {
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-primary:hover {
    background: #5a6fd8;
    transform: translateY(-1px);
}

.btn-danger {
    background: #e74c3c;
    color: white;
}

.btn-danger:hover {
    background: #c0392b;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #95a5a6;
    color: white;
}

.btn-secondary:hover {
    background: #7f8c8d;
    transform: translateY(-1px);
}

.quantity-form {
    display: flex;
    align-items: center;
    gap: 8px;
}

.quantity-input {
    width: 60px;
    padding: 6px 8px;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    font-size: 12px;
    text-align: center;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #717171;
}

.empty-state-icon {
    font-size: 48px;
    margin-bottom: 16px;
    opacity: 0.5;
}

.empty-state-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 8px;
    color: #b0b0b0;
}

.empty-state-text {
    font-size: 14px;
    margin-bottom: 20px;
}

.btn-explore {
    background: #FF385C;
    color: white;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    display: inline-block;
}

.btn-explore:hover {
    background: #e31c5f;
    transform: translateY(-1px);
}

@media (max-width: 768px) {
    .booking-header-row {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .booking-image {
        width: 100%;
        height: 160px;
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

<div class="booking-history-container">
    <div class="booking-header">
        <h1 class="booking-title">Lịch sử đặt tour</h1>
        <div class="booking-subtitle">Quản lý và theo dõi các tour bạn đã đặt</div>
    </div>
    
    <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType === 'success' ? 'success' : 'error' ?>">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>
    
    <div class="booking-list">
        <?php if ($bookings->num_rows > 0): ?>
            <?php while($booking = $bookings->fetch_assoc()): ?>
                <div class="booking-card">
                    <div class="booking-header-row">
                        <img src="<?= '../assets/images/'.htmlspecialchars($booking['hinhAnh']) ?>" 
                             alt="<?= htmlspecialchars($booking['TenTour']) ?>" 
                             class="booking-image">
                        <div class="booking-info">
                            <h3 class="booking-tour-name"><?= htmlspecialchars($booking['TenTour']) ?></h3>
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>