<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tour Du Lịch</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/header.css">
  <link rel="stylesheet" href="../assets/css/index.css">
</head>
<body>
  <header class="airbnb-header">
    <div class="header-container">
      <a href="index.php" class="logo">
        <img src="../assets/images/logo.png" alt="VietTravel Logo" class="logo-image">
      </a>
      <nav class="header-nav">
        <?php if (isset($_SESSION['user_id'])): ?>
          <!-- <a href="booking.php" class="nav-link">Đặt tour</a> -->
          <div class="profile-dropdown">
            <button class="profile-toggle" onclick="toggleProfileDropdown()">
              <div class="profile-avatar">
                <span class="avatar-icon">👤</span>
              </div>
              <span class="user-greeting">Xin chào, <?= htmlspecialchars($_SESSION['username']) ?></span>
              <span class="dropdown-arrow">▼</span>
            </button>
            <div class="dropdown-menu" id="profileDropdown">
              <a href="user_dashboard.php" class="dropdown-item">
                <span class="item-icon">👤</span>
                <span>Tài khoản của tôi</span>
              </a>
              <a href="user_dashboard.php?page=bookings" class="dropdown-item">
                <span class="item-icon">📋</span>
                <span>Lịch sử đặt tour</span>
              </a>
              <div class="dropdown-divider"></div>
              <a href="logout.php" class="dropdown-item">
                <span class="item-icon">🚪</span>
                <span>Đăng xuất</span>
              </a>
            </div>
          </div>
        <?php else: ?>
          <span class="nav-link" onclick="openModal('login')">Đăng nhập</span>
          <span class="nav-link primary" onclick="openModal('register')">Đăng ký</span>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  
  <!--  Modal đăng nhập -->
  <div id="loginModal" class="modal-overlay">
    <div class="modal">
      <button class="modal-close" onclick="closeModal('login')">×</button>
      <div class="modal-header">
        <h2>Đăng nhập</h2>
        <p>Chào mừng bạn trở lại</p>
      </div>
      <div class="modal-body">
        <div id="loginAlert" class="alert" style="display:none;"></div>
        <form id="loginForm">
          <div class="form-group">
            <label for="loginEmail">Email</label>
            <input type="email" id="loginEmail" name="email" class="form-control" required
                   placeholder="Nhập email của bạn">
          </div>
          <div class="form-group">
            <label for="loginPassword">Mật khẩu</label>
            <input type="password" id="loginPassword" name="password" class="form-control" required
                   placeholder="Nhập mật khẩu">
          </div>
          <button type="submit" class="btn-modal">Đăng nhập</button>
        </form>
        <div class="modal-footer">
          <p>Chưa có tài khoản? <a onclick="switchToRegister()">Đăng ký ngay</a></p>
        </div>
      </div>
    </div>
  </div>
  
  <!--  Modal đăng kí -->
  <div id="registerModal" class="modal-overlay">
    <div class="modal">
      <button class="modal-close" onclick="closeModal('register')">×</button>
      <div class="modal-header">
        <h2>Đăng ký</h2>
        <p>Tạo tài khoản mới để bắt đầu hành trình</p>
      </div>
      <div class="modal-body">
        <div id="registerAlert" class="alert" style="display:none;"></div>
        <form id="registerForm">
          <div class="form-group">
            <label for="registerName">Họ và tên</label>
            <input type="text" id="registerName" name="name" class="form-control" required
                   placeholder="Nhập họ và tên của bạn">
          </div>
          <div class="form-group">
            <label for="registerEmail">Email</label>
            <input type="email" id="registerEmail" name="email" class="form-control" required
                   placeholder="Nhập email của bạn">
          </div>
          <div class="form-group">
            <label for="registerPhone">Số điện thoại</label>
            <input type="tel" id="registerPhone" name="phone" class="form-control"
                   placeholder="Nhập số điện thoại">
          </div>
          <div class="form-group">
            <label for="registerPassword">Mật khẩu</label>
            <input type="password" id="registerPassword" name="password" class="form-control" required
                   placeholder="Tạo mật khẩu">
          </div>
          <button type="submit" class="btn-modal">Đăng ký tài khoản</button>
        </form>
        <div class="modal-footer">
          <p>Đã có tài khoản? <a onclick="switchToLogin()">Đăng nhập ngay</a></p>
        </div>
      </div>
    </div>
  </div>
  
  <script>
    function toggleProfileDropdown() {
      const dropdown = document.getElementById('profileDropdown');
      dropdown.classList.toggle('active');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
      const dropdown = document.getElementById('profileDropdown');
      const toggle = document.querySelector('.profile-toggle');
      
      if (dropdown && toggle && !toggle.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.remove('active');
      }
    });

    function openModal(type) {
      const modal = document.getElementById(type + 'Modal');
      modal.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
    
    function closeModal(type) {
      const modal = document.getElementById(type + 'Modal');
      modal.classList.remove('active');
      document.body.style.overflow = '';
      clearAlerts();
    }
    
    function switchToRegister() {
      closeModal('login');
      setTimeout(() => openModal('register'), 300);
    }
    
    function switchToLogin() {
      closeModal('register');
      setTimeout(() => openModal('login'), 300);
    }
    
    function clearAlerts() {
      document.getElementById('loginAlert').style.display = 'none';
      document.getElementById('registerAlert').style.display = 'none';
    }
    
    // Đóng hộp thoại khi nhấp ra bên ngoài
    document.addEventListener('click', function(e) {
      if (e.target.classList.contains('modal-overlay')) {
        const activeModal = document.querySelector('.modal-overlay.active');
        if (activeModal) {
          activeModal.classList.remove('active');
          document.body.style.overflow = '';
          clearAlerts();
        }
      }
    });
    
    // Xử lý việc gửi biểu mẫu đăng nhập.
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      const submitBtn = this.querySelector('button[type="submit"]');
      const originalText = submitBtn.textContent;
      
      submitBtn.textContent = 'Đang đăng nhập...';
      submitBtn.disabled = true;
      
      fetch('login.php', {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
      .then(response => response.text())
      .then(data => {
        if (data.trim() === 'SUCCESS') {
          window.location.reload();
        } else {
          const alertDiv = document.getElementById('loginAlert');
          alertDiv.textContent = 'Email hoặc mật khẩu không đúng.';
          alertDiv.style.display = 'block';
        }
      })
      .catch(error => {
        console.error('Error:', error);
        const alertDiv = document.getElementById('loginAlert');
        alertDiv.textContent = 'Có lỗi xảy ra. Vui lòng thử lại.';
        alertDiv.style.display = 'block';
      })
      .finally(() => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
      });
    });
    
    //Xử lý việc gửi biểu mẫu đăng ký.
    document.getElementById('registerForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      const submitBtn = this.querySelector('button[type="submit"]');
      const originalText = submitBtn.textContent;
      
      submitBtn.textContent = 'Đang đăng ký...';
      submitBtn.disabled = true;
      
      fetch('register.php', {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
      .then(response => response.text())
      .then(data => {
        if (data.trim() === 'SUCCESS') {
          closeModal('register');
          const loginAlert = document.getElementById('loginAlert');
          loginAlert.textContent = 'Đăng ký thành công! Vui lòng đăng nhập.';
          loginAlert.style.display = 'block';
          openModal('login');
        } else {
          const alertDiv = document.getElementById('registerAlert');
          alertDiv.textContent = 'Email đã được đăng ký.';
          alertDiv.style.display = 'block';
        }
      })
      .catch(error => {
        console.error('Error:', error);
        const alertDiv = document.getElementById('registerAlert');
        alertDiv.textContent = 'Có lỗi xảy ra. Vui lòng thử lại.';
        alertDiv.style.display = 'block';
      })
      .finally(() => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
      });
    });
  </script>
  <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
