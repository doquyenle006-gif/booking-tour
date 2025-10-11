# Security Fix Implementation Plan

## Problem Analysis
**Critical Security Vulnerability**: Admin login system has no authentication - any password bypasses security.

### Current State
- `admin/login.php` sets `$_SESSION['admin'] = true` without checking credentials
- `customers` table exists with fields: `MaKH`, `HoTen`, `Email`, `MatKhau`, `SoDienThoai`, `NgayTao`
- Passwords stored in plain text
- Multiple files reference `customers` table

## Solution: Unified User System
Rename `customers` table to `users` and add admin functionality via Quyen-based authentication.

### Phase 1: Database Migration

#### SQL Migration Script
```sql
-- 1. Rename customers table to users
RENAME TABLE customers TO users;

-- 2. Add Quyen column to distinguish admin vs regular users
ALTER TABLE users ADD COLUMN Quyen VARCHAR(10) DEFAULT 'user';

-- 3. Create default admin user
INSERT INTO users (HoTen, Email, MatKhau, SoDienThoai, Quyen)
VALUES ('System Administrator', 'admin@tour.com', 'admin123', '0123456789', 'admin');
```

### Phase 2: File Updates

#### Files to Update:
1. **Public Authentication Files**
   - `public/login.php` - Update table reference from `customers` to `users`
   - `public/register.php` - Update table reference from `customers` to `users`

2. **Admin Authentication Files**
   - `admin/login.php` - Implement proper authentication against `users` table with Quyen check
   - `admin/includes/sidebar.php` - Already has proper session check

3. **Admin Management Files**
   - `admin/customer/customers.php` - Update to work with users table and filter by Quyen
   - `admin/customer/update_customer.php` - Update to work with users table
   - `admin/customer/delete_customer.php` - Update to work with users table

4. **Booking System Files**
   - `public/booking.php` - Update foreign key reference (MaKH remains the same)
   - `admin/booking/bookings.php` - Update JOIN from `customers` to `users`
   - `admin/booking/update_booking.php` - Update JOIN from `customers` to `users`

5. **Dashboard & Statistics**
   - `admin/dashboard.php` - Update table references and statistics queries

6. **Header & Functions**
   - `includes/header.php` - Update login/register AJAX calls
   - `includes/function.php` - Update `requireAdmin()` function

### Phase 3: Authentication Implementation

#### Admin Login Logic
```php
// In admin/login.php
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
    // Show error message
}
```

#### Public Login Updates
- Update table reference from `customers` to `users`
- Keep existing logic for regular users

### Phase 4: Security Enhancements

#### Session Security
- Update `requireAdmin()` function to check both session and Quyen
- Implement session timeout
- Add CSRF protection for forms

#### Password Security (Future Enhancement)
- Implement password hashing with `password_hash()`
- Add password strength requirements

### Phase 5: Testing

#### Test Scenarios:
1. **Admin Login** - Verify only admin users can access admin panel
2. **Regular User Login** - Verify regular users cannot access admin panel
3. **Invalid Credentials** - Verify proper error messages
4. **Existing Data** - Verify all existing customer data works correctly
5. **Booking System** - Verify bookings still work with renamed table

## Implementation Order
1. Backup database
2. Run SQL migration script
3. Update admin login system
4. Update public authentication files
5. Update admin management files
6. Update booking system files
7. Update dashboard and statistics
8. Test all functionality
9. Implement additional security measures

## Risk Mitigation
- **Backup**: Always backup database before migration
- **Testing**: Test thoroughly after each phase
- **Rollback**: Have rollback plan ready
- **Monitoring**: Monitor for any broken functionality

## Success Criteria
- [ ] Admin login requires valid admin credentials
- [ ] Regular users cannot access admin panel
- [ ] All existing customer data preserved and functional
- [ ] Booking system works correctly
- [ ] No broken links or functionality
- [ ] Proper error handling for invalid logins