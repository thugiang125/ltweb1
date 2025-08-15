<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 2 - Danh sách sách phân trang</title>
</head>
<body>

<?php
echo '<p style="font-size:20px; margin-bottom:20px;">
        <a href="index.php">⬅ Quay lại trang chủ</a>
      </p>';

// Tạo dữ liệu
$sach = [];
for ($i = 1; $i <= 100; $i++) {
    $sach[] = ["ten" => "Tensach$i", "noidung" => "Noidung$i"];
}

// Phân trang
$so_dong_moi_trang = 10;
$tong_trang = ceil(count($sach) / $so_dong_moi_trang);
$trang_hien_tai = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($trang_hien_tai < 1) $trang_hien_tai = 1;
if ($trang_hien_tai > $tong_trang) $trang_hien_tai = $tong_trang;

$bat_dau = ($trang_hien_tai - 1) * $so_dong_moi_trang;
$danh_sach_hien_thi = array_slice($sach, $bat_dau, $so_dong_moi_trang);

// Hiển thị bảng
echo "<h2 style='font-size:30px; text-align:center; margin-bottom:15px;'>
        Danh sách sách (Trang $trang_hien_tai / $tong_trang)
      </h2>";

echo "<table border='1' cellpadding='10' cellspacing='0' 
        style='margin: 0 auto; width:60%; font-size:18px; border-collapse: collapse; text-align:center;'>";

echo "<tr style='background-color:#f2f2f2;'>
        <th>STT</th>
        <th>Tên sách</th>
        <th>Nội dung sách</th>
      </tr>";

$stt = $bat_dau + 1;
foreach ($danh_sach_hien_thi as $row) {
    echo "<tr>";
    echo "<td>{$stt}</td>";
    echo "<td>{$row['ten']}</td>";
    echo "<td>{$row['noidung']}</td>";
    echo "</tr>";
    $stt++;
}
echo "</table>";

// Nút chuyển trang dạng ô vuông
echo "<div style='margin-top:20px; text-align:center; font-size:18px;'>";

for ($i = 1; $i <= $tong_trang; $i++) {
    if ($i == $trang_hien_tai) {
        echo "<span style='display:inline-block; 
                           width:35px; 
                           height:35px; 
                           line-height:35px; 
                           margin:3px; 
                           background-color:#007bff; 
                           color:white; 
                           font-weight:bold; 
                           text-align:center;'>$i</span>";
    } else {
        echo "<a href='?page=$i' 
                  style='display:inline-block; 
                         width:35px; 
                         height:35px; 
                         line-height:35px; 
                         margin:3px; 
                         background-color:#f2f2f2; 
                         color:#333; 
                         text-decoration:none; 
                         border:1px solid #ccc; 
                         text-align:center;'>$i</a>";
    }
}

echo "</div>";
?>

</body>
</html>
