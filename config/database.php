<?php
// config/database.php
$servername = "localhost";
$username   = "root";
$password   = "";            // nếu bạn đã đặt mật khẩu MySQL thì điền ở đây
$dbname     = "ql_tour";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("❌ Kết nối thất bại: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Nếu mở file này trực tiếp: hiển thị thông tin test
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    echo "<h2 style='color:green;'>✅ Kết nối DB thành công!</h2>";
    echo "<p>DB: $dbname</p>";
}
?>
