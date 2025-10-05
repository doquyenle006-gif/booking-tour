<?php
include("../config/database.php");
include("../includes/functions.php");
include("../includes/header.php");

$diadiem = $_GET['diadiem'] ?? '';
$ngay = $_GET['ngay'] ?? '';

$where = [];
if ($diadiem !== '') $where[] = "DiaDiem LIKE '%" . $conn->real_escape_string($diadiem) . "%'";
if ($ngay !== '') $where[] = "NgayKhoiHanh <= '" . $conn->real_escape_string($ngay) . "'";
$q = "SELECT * FROM tour";
if ($where) $q .= " WHERE " . implode(' AND ', $where);
$res = $conn->query($q);
?>
<h2>Tìm Tour</h2>
<form method="GET">
    Địa điểm: <input type="text" name="diadiem" value="<?php echo htmlspecialchars($diadiem); ?>">
    Ngày (khởi hành trước): <input type="date" name="ngay" value="<?php echo htmlspecialchars($ngay); ?>">
    <button class="btn" type="submit">Tìm</button>
</form>

<table>
<tr><th>Ảnh</th><th>Tên</th><th>Địa Điểm</th><th>Ngày KH</th><th>Giá</th></tr>
<?php if ($res->num_rows): while ($row = $res->fetch_assoc()): ?>
<tr>
    <td><img class="tour-thumb" src="../assets/images/<?php echo htmlspecialchars($row['hinhAnh']); ?>"></td>
    <td><?php echo htmlspecialchars($row['TenTour']); ?></td>
    <td><?php echo htmlspecialchars($row['DiaDiem']); ?></td>
    <td><?php echo $row['NgayKhoiHanh']; ?></td>
    <td><?php echo formatPrice($row['Gia']); ?></td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="5">Không tìm thấy kết quả.</td></tr>
<?php endif; ?>
</table>

<?php include("../includes/footer.php"); ?>
