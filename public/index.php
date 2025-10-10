<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/function.php';
require_once __DIR__ . '/../includes/header.php';

// Get search parameters
$diadiem = $_GET['diadiem'] ?? '';
$checkin = $_GET['checkin'] ?? '';
$checkout = $_GET['checkout'] ?? '';

// Build query with search filters
$where = [];
if ($diadiem !== '') $where[] = "DiaDiem LIKE '%" . $conn->real_escape_string($diadiem) . "%'";
if ($checkin !== '') $where[] = "NgayKhoiHanh >= '" . $conn->real_escape_string($checkin) . "'";
if ($checkout !== '') $where[] = "NgayKetThuc <= '" . $conn->real_escape_string($checkout) . "'";

$sql = "SELECT * FROM tour";
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY MaTour ASC";

$res = $conn->query($sql);
?>
<!-- Hero Section -->
<div class="airbnb-hero" style="background: linear-gradient(rgba(0,0,0,0.0), rgba(0,0,0,0.5)), url('../assets/images/Vietnam.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat; color: white; padding: 60px 0; margin: -20px -20px 40px -20px; text-align: center; min-height: 400px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
    <h1>Khám phá Việt Nam</h1>
    <p>Tìm kiếm những chuyến du lịch tuyệt vời nhất</p>
    <!-- Search Bar -->
    <form method="GET">
        <div class="search-bar">
            <div class="search-item">
                <div class="search-label">ĐỊA ĐIỂM</div>
                <div class="location-input-wrapper">
                    <input type="text" name="diadiem" class="search-value"
                           placeholder="Tìm địa điểm..." value="<?= htmlspecialchars($diadiem) ?>"
                           oninput="toggleClearButton(this)">
                    <?php if ($diadiem): ?>
                        <span class="clear-input" onclick="clearInput(this)">✕</span>
                    <?php else: ?>
                        <span class="clear-input" style="display:none;" onclick="clearInput(this)">✕</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="search-item">
                <div class="search-label">CHECK-IN</div>
                <div class="date-input-wrapper">
                    <input type="date" name="checkin" class="search-value" value="<?= htmlspecialchars($checkin) ?>"
                           onchange="toggleClearButton(this)">
                    <?php if ($checkin): ?>
                        <span class="clear-input" onclick="clearInput(this)">✕</span>
                    <?php else: ?>
                        <span class="clear-input" style="display:none;" onclick="clearInput(this)">✕</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="search-item">
                <div class="search-label">CHECK-OUT</div>
                <div class="date-input-wrapper">
                    <input type="date" name="checkout" class="search-value" value="<?= htmlspecialchars($checkout) ?>"
                           onchange="toggleClearButton(this)">
                    <?php if ($checkout): ?>
                        <span class="clear-input" onclick="clearInput(this)">✕</span>
                    <?php else: ?>
                        <span class="clear-input" style="display:none;" onclick="clearInput(this)">✕</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="search-item">
                <button type="submit" class="search-button">
                    <svg viewBox="0 0 32 32" width="20" height="20" fill="currentColor">
                        <path d="M13 0C5.82 0 0 5.82 0 13s5.82 13 13 13c3.04 0 5.83-1.11 7.99-2.95l7.48 7.48a1 1 0 0 0 1.41-1.41l-7.48-7.48A12.94 12.94 0 0 0 26 13C26 5.82 20.18 0 13 0zm0 2c6.08 0 11 4.92 11 11s-4.92 11-11 11S2 19.08 2 13 6.92 2 13 2z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function toggleClearButton(input) {
    const clearButton = input.nextElementSibling;
    if (input.value) {
        clearButton.style.display = 'flex';
    } else {
        clearButton.style.display = 'none';
    }
}

function clearInput(button) {
    const input = button.previousElementSibling;
    input.value = '';
    button.style.display = 'none';
    
    // Kích hoạt sự kiện input/change để cập nhật các bộ lắng nghe
    if (input.type === 'text') {
        input.dispatchEvent(new Event('input', { bubbles: true }));
    } else {
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }
}
function handleBookTour(tourId) {
    <?php if (isset($_SESSION['user_id'])): ?>
        // Người dùng đã đăng nhập, chuyển hướng đến trang đặt tour
        window.location.href = 'booking.php?id=' + tourId;
    <?php else: ?>
        // Người dùng chưa đăng nhập, hãy mở hộp thoại đăng nhập.
        openModal('login');
    <?php endif; ?>
}
</script>

<!-- Filter Section -->
 <div class="filter-section">
    <div class="filter-scroll">
        <div class="filter-item active">Tất cả</div>
        <div class="filter-item">Biển đảo</div>
        <div class="filter-item">Núi rừng</div>
        <div class="filter-item">Thành phố</div>
        <div class="filter-item">Văn hóa</div>
        <div class="filter-item">Ẩm thực</div>
        <div class="filter-item">Mạo hiểm</div>
    </div>
</div> 

<!-- Tour Grid -->
<h2 class="section-title">Trải Nghiệm Mỗi Chuyến Đi</h2>
<div class="tour-grid">
    <?php if ($res->num_rows): ?>
        <?php while($row = $res->fetch_assoc()): ?>
        <div class="tour-card">
            <a href="tour_detail.php?id=<?= $row['MaTour'] ?>" style="text-decoration: none; color: inherit;">
                <img src="<?= '../assets/images/'.htmlspecialchars($row['hinhAnh']) ?>"
                     alt="<?= htmlspecialchars($row['TenTour']) ?>"
                     class="tour-image">
                <div class="tour-info">
                    <div class="tour-location">📍 <?= htmlspecialchars($row['DiaDiem']) ?></div>
                    <div class="tour-title"><?= htmlspecialchars($row['TenTour']) ?></div>
                    <div class="tour-dates">
                        📅 <?= date('d/m/Y', strtotime($row['NgayKhoiHanh'])) ?> - <?= date('d/m/Y', strtotime($row['NgayKetThuc'])) ?>
                    </div>
                    <div class="tour-price">
                        <?= formatPrice($row['Gia']) ?>
                    </div>
                </div>
            </a>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="grid-column: 1 / -1; text-align:center; padding:60px; color:#717171;">
            <h3 style="color:#b0b0b0; margin-bottom:16px;">Không tìm thấy tour nào</h3>
            <p>Hãy thử thay đổi tiêu chí tìm kiếm hoặc <a href="index.php" style="color:#FF385C;">xem tất cả tour</a></p>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

