# File Update Checklist

## Files That Need Updates After Database Migration

### 1. Public Authentication Files

#### `public/login.php`
**Changes Required:**
- Line 32: Change `customers` to `users`
- Update query: `SELECT MaKH, HoTen, Email, MatKhau FROM users WHERE Email = ?`

**Current Code:**
```php
$stmt = $conn->prepare("SELECT MaKH, HoTen, Email, MatKhau FROM customers WHERE Email = ?");
```

**Updated Code:**
```php
$stmt = $conn->prepare("SELECT MaKH, HoTen, Email, MatKhau FROM users WHERE Email = ?");
```

#### `public/register.php`
**Changes Required:**
- Line 17: Change `customers` to `users`
- Line 21: Change `customers` to `users`

**Current Code:**
```php
$check = $conn->query("SELECT * FROM customers WHERE Email='$email'");
$conn->query("INSERT INTO customers (HoTen, Email, MatKhau, SoDienThoai) VALUES ('$name','$email','$pass','$phone')");
```

**Updated Code:**
```php
$check = $conn->query("SELECT * FROM users WHERE Email='$email'");
$conn->query("INSERT INTO users (HoTen, Email, MatKhau, SoDienThoai) VALUES ('$name','$email','$pass','$phone')");
```

### 2. Admin Authentication Files

#### `admin/login.php` - MAJOR SECURITY FIX
**Complete Rewrite Required:**
- Remove current insecure authentication
- Implement proper authentication against users table
- Add Quyen check for admin access

**Current Insecure Code:**
```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['admin'] = true; // Set session
    header("Location: dashboard.php"); // Chuyển sang dashboard
    exit;
}
```

**New Secure Code:**
```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);
    
    $stmt = $conn->prepare("SELECT MaKH, HoTen, Email, MatKhau, Quyen FROM users WHERE Email = ? AND Quyen = 'admin'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if ($password === $user['MatKhau']) {
            $_SESSION['admin'] = true;
            $_SESSION['admin_id'] = $user['MaKH'];
            $_SESSION['admin_name'] = $user['HoTen'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Email hoặc mật khẩu không đúng!";
}
```

### 3. Admin Management Files

#### `admin/customer/customers.php`
**Changes Required:**
- Line 9: Change `customers` to `users`
- Line 11: Update WHERE clause for search
- Update all table references

**Current Code:**
```php
$sql = "SELECT * FROM customers";
if (!empty($keyword)) {
    $sql .= " WHERE HoTen LIKE '%$keyword%' OR Email LIKE '%$keyword%' OR SoDienThoai LIKE '%$keyword%'";
}
```

**Updated Code:**
```php
$sql = "SELECT * FROM users WHERE role = 'user'";
if (!empty($keyword)) {
    $sql .= " AND (HoTen LIKE '%$keyword%' OR Email LIKE '%$keyword%' OR SoDienThoai LIKE '%$keyword%')";
}
```

#### `admin/customer/update_customer.php`
**Changes Required:**
- Line 12: Change `customers` to `users`
- Line 24: Change `customers` to `users`

#### `admin/customer/delete_customer.php`
**Changes Required:**
- Line 12: Change `customers` to `users`

### 4. Booking System Files

#### `public/booking.php`
**Changes Required:**
- Line 17: Update foreign key reference (MaKH remains the same)

#### `admin/booking/bookings.php`
**Changes Required:**
- Lines 11-14: Change JOIN from `customers` to `users`
- Line 17: Update search condition

**Current Code:**
```php
$q = "SELECT b.MaBooking, b.NgayDat, b.SoLuong, b.TrangThai,
         t.TenTour, c.HoTen
  FROM bookings b
  LEFT JOIN tour t ON b.MaTour = t.MaTour
  LEFT JOIN customers c ON b.MaKH = c.MaKH";
```

**Updated Code:**
```php
$q = "SELECT b.MaBooking, b.NgayDat, b.SoLuong, b.TrangThai,
         t.TenTour, c.HoTen
  FROM bookings b
  LEFT JOIN tour t ON b.MaTour = t.MaTour
  LEFT JOIN users c ON b.MaKH = c.MaKH";
```

#### `admin/booking/update_booking.php`
**Changes Required:**
- Lines 13-16: Change JOIN from `customers` to `users`

### 5. Dashboard & Statistics

#### `admin/dashboard.php`
**Changes Required:**
- Line 7: Change `customers` to `users` with role filter
- Lines 21-23: Change JOIN from `customers` to `users`

**Current Code:**
```php
$total_customers = $conn->query("SELECT COUNT(*) as count FROM customers")->fetch_assoc()['count'];
```

**Updated Code:**
```php
$total_customers = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
```

### 6. Header & Functions

#### `includes/header.php`
**Changes Required:**
- Update AJAX login/register calls to use `users` table

#### `includes/function.php`
**Changes Required:**
- Update `requireAdmin()` to check both session and role if needed

### 7. File Renaming (Optional)
Consider renaming these files for clarity:
- `admin/customer/customers.php` → `admin/user/users.php`
- `admin/customer/update_customer.php` → `admin/user/update_user.php`
- `admin/customer/delete_customer.php` → `admin/user/delete_user.php`

## Update Priority Order

### High Priority (Must Update First)
1. `admin/login.php` - Security fix
2. `public/login.php` - User authentication
3. `public/register.php` - User registration

### Medium Priority
4. `admin/dashboard.php` - Statistics
5. `admin/booking/bookings.php` - Booking management
6. `admin/booking/update_booking.php` - Booking updates

### Low Priority
7. `admin/customer/customers.php` - User management
8. `admin/customer/update_customer.php` - User updates
9. `admin/customer/delete_customer.php` - User deletion
10. `public/booking.php` - Public booking
11. `includes/header.php` - Header functions
12. `includes/function.php` - Utility functions

## Testing Checklist
After updates, test:
- [ ] Admin login with correct credentials
- [ ] Admin login with incorrect credentials
- [ ] Regular user login
- [ ] User registration
- [ ] Admin dashboard access
- [ ] User management in admin panel
- [ ] Booking functionality
- [ ] Search functionality
- [ ] All admin pages require authentication