# Database Migration Script

## SQL Commands to Execute

### Step 1: Rename Customers Table to Users
```sql
RENAME TABLE customers TO users;
```

### Step 2: Add Quyen Column (Vietnamese for Role)
```sql
ALTER TABLE users ADD COLUMN Quyen VARCHAR(10) DEFAULT 'user';
```

### Step 3: Create Default Admin User
```sql
INSERT INTO users (HoTen, Email, MatKhau, SoDienThoai, Quyen)
VALUES ('System Administrator', 'admin@tour.com', 'admin123', '0123456789', 'admin');
```

### Step 4: Update Existing Users (Set all existing users as regular users)
```sql
UPDATE users SET Quyen = 'user' WHERE Quyen IS NULL OR Quyen = '';
```

## Complete Migration Script (Run All at Once)
```sql
-- Database Migration: Customers to Users with Admin Role
-- WARNING: Backup your database before running this script!

-- 1. Rename table
RENAME TABLE customers TO users;

-- 2. Add Quyen column (Vietnamese for role)
ALTER TABLE users ADD COLUMN Quyen VARCHAR(10) DEFAULT 'user';

-- 3. Create default admin user
INSERT INTO users (HoTen, Email, MatKhau, SoDienThoai, Quyen)
VALUES ('System Administrator', 'admin@tour.com', 'admin123', '0123456789', 'admin');

-- 4. Ensure all existing users have 'user' Quyen
UPDATE users SET Quyen = 'user' WHERE Quyen IS NULL OR Quyen = '';

-- 5. Verify the migration
SELECT COUNT(*) as total_users FROM users;
SELECT COUNT(*) as admin_users FROM users WHERE Quyen = 'admin';
SELECT COUNT(*) as regular_users FROM users WHERE Quyen = 'user';
```

## Verification Queries
After running the migration, verify with these queries:

```sql
-- Check table structure
DESCRIBE users;

-- Check user counts
SELECT Quyen, COUNT(*) as count FROM users GROUP BY Quyen;

-- Verify admin user exists
SELECT MaKH, HoTen, Email, Quyen FROM users WHERE Quyen = 'admin';
```

## Rollback Script (In Case of Issues)
```sql
-- Rollback: Users back to Customers
RENAME TABLE users TO customers;
ALTER TABLE customers DROP COLUMN Quyen;
DELETE FROM customers WHERE Email = 'admin@tour.com';
```

## Important Notes

### Before Migration:
1. **Backup your database** - This is critical!
2. Test on a development environment first
3. Ensure no users are actively using the system during migration

### After Migration:
1. Update all PHP files to reference `users` table instead of `customers`
2. Test admin login with credentials: admin@tour.com / admin123
3. Test regular user login functionality
4. Verify booking system still works

### Default Admin Credentials:
- **Email**: admin@tour.com
- **Password**: admin123
- **Quyen**: admin

### File Updates Required:
After running this migration, you need to update all PHP files that reference:
- `customers` table → `users` table
- `MaKH` field remains the same (no need to change to MaUser)
- Add Quyen checks for admin authentication (WHERE Quyen = 'admin')

## Expected Results
- ✅ `customers` table renamed to `users`
- ✅ New `Quyen` column added with values 'admin' or 'user'
- ✅ Default admin user created
- ✅ All existing users set as regular users
- ✅ Admin authentication now requires valid credentials