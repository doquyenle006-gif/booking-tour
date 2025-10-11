<?php
// Bắt đầu session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra quyền admin
if (empty($_SESSION['admin'])) {
    header("Location: ../login.php"); // Điều chỉnh đường dẫn nếu cần
    exit;
}

// Xác định trang hiện tại để đánh dấu active
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

// Xác định đường dẫn cơ sở cho các liên kết trong sidebar
$base_path = '';
if ($current_dir == 'tour' || $current_dir == 'booking' || $current_dir == 'customer' || $current_dir == 'user') {
    $base_path = '../'; // Nếu đang ở trong thư mục con, cần lùi lại một cấp
    $current_page = $current_dir . '/' . $current_page; // Cập nhật current_page để so sánh
}
// Các trang khác như dashboard đều ở cấp admin/ nên không cần ../

?>
<style>
.sidebar {
    width: 280px;
    background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
    color: #ecf0f1;
    padding: 0;
    box-shadow: 4px 0 15px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
    transition: all 0.3s ease;
}

.sidebar.collapsed {
    width: 70px;
}

.sidebar-header {
    padding: 20px 15px;
    text-align: center;
    background: rgba(0, 0, 0, 0.2);
    border-bottom: 1px solid #4a6572;
    position: relative;
}

.sidebar-header h2 {
    margin: 0;
    color: #ecf0f1;
    font-size: 18px;
    font-weight: 600;
    letter-spacing: 0.5px;
    transition: opacity 0.3s ease;
}

.sidebar.collapsed .sidebar-header h2 {
    opacity: 0;
}

.toggle-btn {
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.1);
    border: none;
    color: #ecf0f1;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.toggle-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-50%) scale(1.1);
}

.sidebar.collapsed .toggle-btn {
    right: 50%;
    transform: translate(50%, -50%) rotate(180deg);
}

.sidebar-nav {
    flex: 1;
    padding: 20px 0;
    transition: all 0.3s ease;
}

.sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar ul li {
    margin: 8px 15px;
    border-radius: 8px;
    overflow: hidden;
}

.sidebar ul li a {
    color: #bdc3c7;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px 20px;
    transition: all 0.3s ease;
    font-weight: 500;
    border-radius: 8px;
    white-space: nowrap;
}

.sidebar.collapsed .sidebar-nav ul li a span {
    opacity: 0;
    width: 0;
    overflow: hidden;
    position: absolute;
}

/* Ensure icons remain visible when sidebar is collapsed */
.sidebar.collapsed .sidebar-nav ul li a {
    justify-content: center;
    padding: 15px;
}

.sidebar.collapsed .sidebar-nav ul li a::before {
    display: none; /* Hide the active indicator line when collapsed */
}

/* Show tooltip on hover when collapsed */
.sidebar.collapsed .sidebar-nav ul li {
    position: relative;
}

.sidebar.collapsed .sidebar-nav ul li a::after {
    content: attr(data-tooltip);
    position: absolute;
    left: 100%;
    top: 50%;
    transform: translateY(-50%);
    background: #2c3e50;
    color: white;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 14px;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 1001;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.sidebar.collapsed .sidebar-nav ul li a:hover::after {
    opacity: 1;
    visibility: visible;
    left: calc(100% + 10px);
}

.sidebar ul li a:hover {
    background: rgba(52, 152, 219, 0.1);
    color: #3498db;
    transform: translateX(5px);
}

.sidebar ul li.active a {
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    transform: translateX(5px);
}

.sidebar ul li a::before {
    content: '';
    width: 4px;
    height: 0;
    background: #3498db;
    border-radius: 2px;
    transition: height 0.3s ease;
}

.sidebar ul li.active a::before {
    height: 20px;
}

.sidebar-footer {
    padding: 20px;
    border-top: 1px solid #4a6572;
    background: rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.sidebar.collapsed .sidebar-footer {
    padding: 20px 10px;
}

.logout-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 12px 0px;
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    width: 100%;
    cursor: pointer;
    white-space: nowrap;
}

.sidebar.collapsed .logout-btn span {
    opacity: 0;
    width: 0;
    overflow: hidden;
    position: absolute;
}

/* Fix logout button in collapsed state */
.sidebar-footer {
    position: relative;
}

.sidebar.collapsed .logout-btn {
    position: relative;
}

.sidebar.collapsed .logout-btn::after {
    content: attr(data-tooltip);
    position: absolute;
    left: 100%;
    top: 50%;
    transform: translateY(-50%);
    background: #2c3e50;
    color: white;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 14px;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 1001;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.sidebar.collapsed .logout-btn:hover::after {
    opacity: 1;
    visibility: visible;
    left: calc(100% + 10px);
}

.logout-btn:hover {
    background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
}

/* Adjust main content when sidebar is expanded */
body:not(.sidebar-collapsed) {
    padding-left: 280px !important;
}

/* Adjust main content when sidebar is collapsed */
body.sidebar-collapsed {
    padding-left: 70px !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }
    
    .sidebar-nav {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .sidebar ul li {
        margin: 5px;
        flex: 1;
        min-width: 120px;
    }
}
</style>
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2>🚀 Admin Panel</h2>
        <button class="toggle-btn" id="sidebarToggle">
            ‹
        </button>
    </div>
    
    <nav class="sidebar-nav">
        <ul>
            <li class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <a href="<?= $base_path ?>dashboard.php" data-tooltip="Dashboard">
                    📊 <span>Dashboard</span>
                </a>
            </li>
            <li class="<?php echo ($current_page == 'tour/tours.php') ? 'active' : ''; ?>">
                <a href="<?= $base_path ?>tour/tours.php" data-tooltip="Quản lý Tour">
                    🏝️ <span>Quản lý Tour</span>
                </a>
            </li>
            <li class="<?php echo ($current_page == 'booking/bookings.php') ? 'active' : ''; ?>">
                <a href="<?= $base_path ?>booking/bookings.php" data-tooltip="Quản lý Đặt Tour">
                    📋 <span>Quản lý Đặt Tour</span>
                </a>
            </li>
            <li class="<?php echo ($current_page == 'user/users.php') ? 'active' : ''; ?>">
                <a href="<?= $base_path ?>user/users.php" data-tooltip="Quản lý Khách hàng">
                    👥 <span>Quản lý Khách hàng</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="sidebar-footer">
        <a href="<?= $base_path ?>logout.php" class="logout-btn" data-tooltip="Đăng xuất">
            🚪 <span>Đăng xuất</span>
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const body = document.body;
    
    // Check localStorage for saved state
    const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    
    if (isCollapsed) {
        sidebar.classList.add('collapsed');
        body.classList.add('sidebar-collapsed');
    }
    
    toggleBtn.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');
        body.classList.toggle('sidebar-collapsed');
        
        // Save state to localStorage
        const isNowCollapsed = sidebar.classList.contains('collapsed');
        localStorage.setItem('sidebarCollapsed', isNowCollapsed);
    });
    
    // Adjust main content padding for all admin pages
    const mainContents = document.querySelectorAll('.main-content');
    mainContents.forEach(content => {
        if (body.classList.contains('sidebar-collapsed')) {
            content.style.paddingLeft = '70px';
        }
    });
});
</script>