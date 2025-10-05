<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/function.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$MaTour = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$userId = $_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $soLuong = (int)$_POST['soluong'];
    $conn->query("INSERT INTO bookings (MaTour, MaKH, SoLuong) VALUES ($MaTour, $userId, $soLuong)");
    $msg = "Đặt tour thành công!";
}

$tq = $conn->query("SELECT * FROM tour WHERE MaTour=$MaTour")->fetch_assoc();
require_once __DIR__ . '/../includes/header.php';
?>
<style>
.booking-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

.booking-header {
    margin-bottom: 40px;
}

.booking-title {
    font-size: 32px;
    font-weight: 600;
    color: #222;
    margin-bottom: 16px;
}

.booking-subtitle {
    font-size: 18px;
    color: #717171;
    margin-bottom: 24px;
}

.booking-content {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 40px;
    align-items: start;
}

.booking-info {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
}

.booking-image {
    width: 100%;
    height: 300px;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 24px;
}

.info-section {
    margin-bottom: 24px;
    padding-bottom: 24px;
    border-bottom: 1px solid #f0f0f0;
}

.info-section:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.info-label {
    font-size: 14px;
    color: #717171;
    margin-bottom: 8px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    font-size: 16px;
    color: #222;
    font-weight: 500;
}

.tour-price {
    font-size: 24px;
    font-weight: 600;
    color: #222;
    margin-bottom: 8px;
}

.booking-form {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
}

.form-group {
    margin-bottom: 24px;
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

.btn-submit {
    width: 100%;
    padding: 16px;
    background: #FF385C;
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 16px;
}

.btn-submit:hover {
    background: #e31c5f;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 56, 92, 0.3);
}

.alert {
    background: #c6f6d5;
    color: #276749;
    padding: 16px;
    border-radius: 10px;
    margin-bottom: 24px;
    border-left: 4px solid #68d391;
    font-size: 14px;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #222;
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

@media (max-width: 768px) {
    .booking-content {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .booking-title {
        font-size: 24px;
    }
    
    .booking-info,
    .booking-form {
        padding: 24px;
    }
}
</style>

<div class="booking-container">
    <div class="booking-header">
        <h1 class="booking-title">Đặt tour</h1>
        <div class="booking-subtitle">Hoàn tất thông tin để đặt tour của bạn</div>
    </div>
    
    <div class="booking-content">
        <div class="booking-info">
            <img src="<?= '../assets/images/'.htmlspecialchars($tq['hinhAnh']) ?>"
                 alt="<?= htmlspecialchars($tq['TenTour']) ?>"
                 class="booking-image">
            
            <div class="info-section">
                <div class="info-label">Tour</div>
                <div class="info-value"><?= htmlspecialchars($tq['TenTour']) ?></div>
                <div class="info-value">📍 <?= htmlspecialchars($tq['DiaDiem']) ?></div>
            </div>
            
            <div class="info-section">
                <div class="info-label">Thời gian</div>
                <div class="info-value">
                    📅 <?= date('d/m/Y', strtotime($tq['NgayKhoiHanh'])) ?> - <?= date('d/m/Y', strtotime($tq['NgayKetThuc'])) ?>
                </div>
            </div>
            
            <div class="info-section">
                <div class="info-label">Giá</div>
                <div class="tour-price"><?= formatPrice($tq['Gia']) ?></div>
            </div>
        </div>
        
        <div class="booking-form">
            <?php if ($msg): ?>
                <div class="alert"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="soluong">Số lượng khách</label>
                    <input type="number" id="soluong" name="soluong" class="form-control"
                           value="1" min="1" max="10" required>
                </div>
                
                <button type="submit" class="btn-submit">Xác nhận đặt tour</button>
            </form>
        </div>
    </div>
    
    <a href="tour_detail.php?id=<?= $MaTour ?>" class="btn-back">
        <span>←</span>
        <span>Quay lại chi tiết tour</span>
    </a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
