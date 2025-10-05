<?php
include("../config/database.php");
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM customers WHERE Email='$email'");
    if ($check->num_rows) {
        $msg = "Email đã được đăng ký.";
    } else {
        $conn->query("INSERT INTO customers (HoTen, Email, MatKhau, SoDienThoai) VALUES ('$name','$email','$pass','$phone')");
        header("Location: login.php");
        exit;
    }
}
include("../includes/header.php");
?>
<h2>Đăng ký</h2>
<?php if ($msg) echo "<div class='alert'>$msg</div>"; ?>
<form method="POST">
    Họ tên: <input type="text" name="name" required>
    Email: <input type="email" name="email" required>
    SĐT: <input type="text" name="phone">
    Mật khẩu: <input type="password" name="password" required>
    <button class="btn" type="submit">Đăng ký</button>
</form>
<?php include("../includes/footer.php"); ?>
