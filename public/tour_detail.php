<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/function.php';
require_once __DIR__ . '/../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$res = $conn->query("SELECT * FROM tour WHERE MaTour = $id");
$t = $res->fetch_assoc();

if (!$t) {
    echo "<div class='alert'>Không tìm thấy tour.</div>";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}
?>
<style>
.tour-detail-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

.tour-detail-header {
    margin-bottom: 40px;
}

.tour-detail-title {
    font-size: 32px;
    font-weight: 600;
    color: #222;
    margin-bottom: 16px;
    line-height: 1.2;
}

.tour-detail-location {
    font-size: 18px;
    color: #717171;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.tour-detail-content {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 40px;
    align-items: start;
}

.tour-detail-image {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}

.tour-detail-info {
    background: white;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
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

.tour-dates {
    font-size: 16px;
    color: #717171;
}

.btn-book {
    display: inline-block;
    background: #FF385C;
    color: white;
    padding: 16px 32px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    width: 100%;
    text-align: center;
    margin-top: 16px;
}

.btn-book:hover {
    background: #e31c5f;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 56, 92, 0.3);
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
    .tour-detail-content {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .tour-detail-title {
        font-size: 24px;
    }
    
    .tour-detail-image {
        height: 300px;
    }
    
    .tour-detail-info {
        padding: 24px;
    }
}
</style>

<div class="tour-detail-container">
    <div class="tour-detail-header">
        <h1 class="tour-detail-title"><?= htmlspecialchars($t['TenTour']) ?></h1>
        <div class="tour-detail-location">
            <span>📍</span>
            <span><?= htmlspecialchars($t['DiaDiem']) ?></span>
        </div>
    </div>
    
    <div class="tour-detail-content">
        <div>
            <img src="<?= '../assets/images/'.htmlspecialchars($t['hinhAnh']) ?>"
                 alt="<?= htmlspecialchars($t['TenTour']) ?>"
                 class="tour-detail-image">
        </div>
        
        <div class="tour-detail-info">
            <div class="info-section">
                <div class="info-label">Giá tour</div>
                <div class="tour-price"><?= formatPrice($t['Gia']) ?></div>
                <div class="tour-dates">
                    📅 <?= date('d/m/Y', strtotime($t['NgayKhoiHanh'])) ?> - <?= date('d/m/Y', strtotime($t['NgayKetThuc'])) ?>
                </div>
            </div>
            
            <div class="info-section">
                <div class="info-label">Hướng dẫn viên</div>
                <div class="info-value"><?= htmlspecialchars($t['HuongDanVien']) ?></div>
                <div class="info-value">📞 <?= htmlspecialchars($t['SoDienThoai']) ?></div>
            </div>
            
            <button class="btn-book" onclick="handleBookTour(<?= $t['MaTour'] ?>)">Đặt tour ngay</button>
        </div>
    </div>
    
    <a href="index.php" class="btn-back">
        <span>←</span>
        <span>Quay lại danh sách tour</span>
    </a>
</div>

<script>
function handleBookTour(tourId) {
    <?php if (isset($_SESSION['user_id'])): ?>
        // User is logged in, redirect to booking page
        window.location.href = 'booking.php?id=' + tourId;
    <?php else: ?>
        // User is not logged in, open login modal
        openModal('login');
    <?php endif; ?>
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
