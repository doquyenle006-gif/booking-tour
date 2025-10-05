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
<style>
/* Airbnb-style Design */
.airbnb-hero {
    /* background: linear-gradient(135deg, #FF385C 0%, #FF385C 50%, #FF385C 100%); */
    color: white;
    padding: 60px 0;
    margin: -20px -20px 40px -20px;
    text-align: center;
}

.airbnb-hero h1 {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 16px;
    letter-spacing: -0.5px;
}

.airbnb-hero p {
    font-size: 18px;
    opacity: 0.9;
    margin-bottom: 30px;
}

.search-bar {
    background: white;
    border-radius: 32px;
    padding: 4px;
    box-shadow: 0 16px 40px rgba(0,0,0,0.12);
    display: inline-flex;
    gap: 0;
    max-width: 850px;
    width: 95%;
    border: 1px solid #e0e0e0;
    transition: box-shadow 0.3s ease;
}

.search-bar:hover {
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

.search-item {
    padding: 12px 20px;
    border-right: 1px solid #e0e0e0;
    flex: 1;
    text-align: left;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    min-width: 0;
}

.search-item:first-child {
    border-radius: 28px 0 0 28px;
}

.search-item:last-child {
    border-right: none;
    flex: 0 0 auto;
    border-radius: 0 28px 28px 0;
}

.search-item:hover {
    background: #f7f7f7;
}

.search-item:focus-within {
    background: #f0f8ff;
    border-radius: 24px;
}

.search-label {
    font-size: 10px;
    font-weight: 700;
    color: #222;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.search-value {
    font-size: 14px;
    color: #222;
    font-weight: 500;
    width: 100%;
    border: none;
    outline: none;
    background: transparent;
    padding: 0;
}

.search-value::placeholder {
    color: #717171;
    font-weight: 400;
}

.location-input-wrapper {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
}

.date-input-wrapper {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
}

.clear-input {
    color: #FF385C;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
    padding: 2px 4px;
    border-radius: 50%;
    background: rgba(255, 56, 92, 0.1);
    width: 16px;
    height: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.2s;
    flex-shrink: 0;
}

.clear-input:hover {
    background: rgba(255, 56, 92, 0.2);
}

.search-button {
    background: #FF385C;
    color: white;
    border: none;
    border-radius: 24px;
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    margin: 0 4px;
}

.search-button:hover {
    background: #e31c5f;
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(255, 56, 92, 0.3);
}

.search-button:active {
    transform: scale(0.98);
}

/* Tour Grid */
.tour-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 24px;
    padding: 0 20px;
}

.tour-card {
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    cursor: pointer;
}

.tour-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.12);
}

.tour-image {
    width: 100%;
    height: 240px;
    object-fit: cover;
    border-radius: 12px;
}

.tour-info {
    padding: 16px 8px 8px;
}

.tour-location {
    font-size: 14px;
    color: #717171;
    margin-bottom: 4px;
}

.tour-title {
    font-size: 16px;
    font-weight: 500;
    color: #222;
    margin-bottom: 8px;
    line-height: 1.3;
}

.tour-dates {
    font-size: 14px;
    color: #717171;
    margin-bottom: 8px;
}

.tour-price {
    font-size: 16px;
    font-weight: 600;
    color: #222;
}

.tour-price span {
    font-weight: 400;
    color: #717171;
}

.section-title {
    font-size: 32px;
    font-weight: 600;
    margin: 60px 20px 24px;
    color: #222;
}

/* Filter Section */
.filter-section {
    padding: 0 20px 24px;
    border-bottom: 1px solid #e0e0e0;
    margin-bottom: 24px;
}

.filter-scroll {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    padding-bottom: 8px;
}

.filter-item {
    padding: 8px 16px;
    border: 1px solid #e0e0e0;
    border-radius: 20px;
    font-size: 14px;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.2s;
}

.filter-item:hover {
    border-color: #222;
}

.filter-item.active {
    background: #222;
    color: white;
    border-color: #222;
}

/* Responsive */
@media (max-width: 768px) {
    .airbnb-hero h1 {
        font-size: 32px;
    }
    
    .search-bar {
        flex-direction: column;
        border-radius: 12px;
        gap: 1px;
    }
    
    .search-item {
        border-right: none;
        border-bottom: 1px solid #e0e0e0;
    }
    
    .search-item:last-child {
        border-bottom: none;
    }
    
    .tour-grid {
        grid-template-columns: 1fr;
        padding: 0 16px;
    }
}
</style>

<!-- Hero Section -->
<div class="airbnb-hero">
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
    
    // Trigger input/change event to update any listeners
    if (input.type === 'text') {
        input.dispatchEvent(new Event('input', { bubbles: true }));
    } else {
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }
}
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
<h2 class="section-title">Khám phá các tour du lịch</h2>
<div class="tour-grid">
    <?php if ($res->num_rows): ?>
        <?php while($row = $res->fetch_assoc()): ?>
        <a href="tour_detail.php?id=<?= $row['MaTour'] ?>" class="tour-card" style="text-decoration: none; color: inherit;">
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
                    <a href="javascript:void(0)"
                       onclick="event.stopPropagation(); handleBookTour(<?= $row['MaTour'] ?>)"
                       style="float:right; background:#FF385C; color:white; padding:8px 16px; border-radius:8px; text-decoration:none; font-size:14px;">
                        Đặt ngay
                    </a>
                </div>
            </div>
        </a>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="grid-column: 1 / -1; text-align:center; padding:60px; color:#717171;">
            <h3 style="color:#b0b0b0; margin-bottom:16px;">Không tìm thấy tour nào</h3>
            <p>Hãy thử thay đổi tiêu chí tìm kiếm hoặc <a href="index.php" style="color:#FF385C;">xem tất cả tour</a></p>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
