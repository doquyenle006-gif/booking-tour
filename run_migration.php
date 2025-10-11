<?php
// Database Migration Script
include("config/database.php");

echo "Starting database migration...\n";

try {
    // 1. Rename customers table to users
    echo "1. Renaming customers table to users... ";
    $result = $conn->query("RENAME TABLE customers TO users");
    if ($result) {
        echo "✅ SUCCESS\n";
    } else {
        echo "❌ FAILED: " . $conn->error . "\n";
        exit;
    }

    // 2. Add Quyen column
    echo "2. Adding Quyen column... ";
    $result = $conn->query("ALTER TABLE users ADD COLUMN Quyen VARCHAR(10) DEFAULT 'user'");
    if ($result) {
        echo "✅ SUCCESS\n";
    } else {
        echo "❌ FAILED: " . $conn->error . "\n";
        exit;
    }

    // 3. Create default admin user
    echo "3. Creating default admin user... ";
    $result = $conn->query("INSERT INTO users (HoTen, Email, MatKhau, SoDienThoai, Quyen) VALUES ('System Administrator', 'admin@tour.com', 'admin123', '0123456789', 'admin')");
    if ($result) {
        echo "✅ SUCCESS\n";
    } else {
        echo "❌ FAILED: " . $conn->error . "\n";
        exit;
    }

    // 4. Update existing users
    echo "4. Updating existing users... ";
    $result = $conn->query("UPDATE users SET Quyen = 'user' WHERE Quyen IS NULL OR Quyen = ''");
    if ($result) {
        echo "✅ SUCCESS\n";
    } else {
        echo "❌ FAILED: " . $conn->error . "\n";
        exit;
    }

    // 5. Verify migration
    echo "5. Verifying migration...\n";
    $total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
    $admin_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE Quyen = 'admin'")->fetch_assoc()['count'];
    $regular_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE Quyen = 'user'")->fetch_assoc()['count'];

    echo "   Total users: $total_users\n";
    echo "   Admin users: $admin_users\n";
    echo "   Regular users: $regular_users\n";

    echo "\n🎉 Database migration completed successfully!\n";
    echo "Default admin credentials:\n";
    echo "Email: admin@tour.com\n";
    echo "Password: admin123\n";

} catch (Exception $e) {
    echo "❌ Migration failed: " . $e->getMessage() . "\n";
}

$conn->close();
?>