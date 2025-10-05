<?php
// includes/header.php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tour Du Lịch</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .airbnb-header {
      background: white;
      border-bottom: 1px solid #e0e0e0;
      padding: 16px 0;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    
    .header-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .logo {
      font-size: 24px;
      font-weight: 700;
      color: #FF385C;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .logo-icon {
      font-size: 28px;
    }
    
    .header-nav {
      display: flex;
      align-items: center;
      gap: 24px;
    }
    
    .nav-link {
      color: #222;
      text-decoration: none;
      font-weight: 500;
      padding: 8px 16px;
      border-radius: 20px;
      transition: background-color 0.2s;
      cursor: pointer;
    }
    
    .nav-link:hover {
      background: #f7f7f7;
    }
    
    .nav-link.primary {
      background: #FF385C;
      color: white;
    }
    
    .nav-link.primary:hover {
      background: #e31c5f;
    }
    
    .user-greeting {
      color: #717171;
      font-size: 14px;
    }
    
    /* Modal Styles */
    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 1000;
      padding: 20px;
    }
    
    .modal-overlay.active {
      display: flex;
    }
    
    .modal {
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 400px;
      position: relative;
      overflow: hidden;
      animation: modalSlideIn 0.3s ease-out;
    }
    
    .modal::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #FF385C, #e31c5f);
    }
    
    .modal-header {
      padding: 24px 24px 0;
      text-align: center;
    }
    
    .modal-header h2 {
      color: #222;
      margin-bottom: 8px;
      font-size: 24px;
      font-weight: 600;
    }
    
    .modal-header p {
      color: #717171;
      font-size: 14px;
      margin-bottom: 0;
    }
    
    .modal-body {
      padding: 24px;
    }
    
    .modal-close {
      position: absolute;
      top: 16px;
      right: 16px;
      background: none;
      border: none;
      font-size: 20px;
      cursor: pointer;
      color: #717171;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background-color 0.2s;
    }
    
    .modal-close:hover {
      background: #f7f7f7;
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
    
    .btn-modal {
      width: 100%;
      padding: 14px;
      background: #FF385C;
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 10px;
    }
    
    .btn-modal:hover {
      background: #e31c5f;
      transform: translateY(-1px);
      box-shadow: 0 8px 20px rgba(255, 56, 92, 0.3);
    }
    
    .modal-footer {
      text-align: center;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid #e0e0e0;
      font-size: 14px;
    }
    
    .modal-footer a {
      color: #FF385C;
      text-decoration: none;
      font-weight: 500;
      cursor: pointer;
    }
    
    .modal-footer a:hover {
      text-decoration: underline;
    }
    
    .alert {
      background: #fed7d7;
      color: #c53030;
      padding: 12px 16px;
      border-radius: 10px;
      margin-bottom: 20px;
      border-left: 4px solid #fc8181;
      font-size: 14px;
    }
    
    @keyframes modalSlideIn {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @media (max-width: 768px) {
      .header-container {
        padding: 0 16px;
      }
      
      .header-nav {
        gap: 12px;
      }
      
      .nav-link {
        padding: 6px 12px;
        font-size: 14px;
      }
      
      .modal {
        margin: 20px;
      }
    }
  </style>
</head>
<body>
  <header class="airbnb-header">
    <div class="header-container">
      <a href="index.php" class="logo">
        <span class="logo-icon">✈️</span>
        <span>TourDuLịch</span>
      </a>
      <nav class="header-nav">
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="booking.php" class="nav-link">Đặt tour</a>
          <span class="user-greeting">Xin chào, <?= htmlspecialchars($_SESSION['username']) ?></span>
          <a href="logout.php" class="nav-link">Đăng xuất</a>
        <?php else: ?>
          <span class="nav-link" onclick="openModal('login')">Đăng nhập</span>
          <span class="nav-link primary" onclick="openModal('register')">Đăng ký</span>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  
  <!-- Login Modal -->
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
  
  <!-- Register Modal -->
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
    
    // Close modal when clicking outside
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
    
    // Handle login form submission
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
    
    // Handle register form submission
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
