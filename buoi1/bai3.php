<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Máy tính đơn giản</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            text-align: center;
        }
        table {
            margin: 50px auto;
            border-collapse: collapse;
            font-size: 22px; /* tăng cỡ chữ */
            border: 2px solid black; /* viền đậm hơn */
        }
        td {
            padding: 14px 20px; /* ô rộng hơn */
        }
        input, select, button {
            padding: 10px;
            font-size: 20px; /* chữ to hơn */
            font-family: "Times New Roman", serif;
        }
        button {
            cursor: pointer;
        }
        a {
            position: absolute;
            top: 10px;
            left: 10px;
            text-decoration: none;
            font-size: 20px;
        }
        h2 {
            font-size: 24px;
        }
        h3 {
            font-size: 24px;
        }
    </style>
</head>
<body>

<a href="index.php">← Quay lại trang chủ</a>

<h2>PHÉP TÍNH TRÊN HAI SỐ</h2>

<form method="post">
    <table border="1">
        <tr>
            <td>Chọn phép tính:</td>
            <td>
                <input type="radio" name="pheptinh" value="cong" checked> Cộng
                <input type="radio" name="pheptinh" value="tru"> Trừ
                <input type="radio" name="pheptinh" value="nhan"> Nhân
                <input type="radio" name="pheptinh" value="chia"> Chia
            </td>
        </tr>
        <tr>
            <td>Số thứ nhất:</td>
            <td><input type="number" name="so1" step="any" required></td>
        </tr>
        <tr>
            <td>Số thứ hai:</td>
            <td><input type="number" name="so2" step="any" required></td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:center;">
                <button type="submit" name="tinh">Tính</button>
            </td>
        </tr>
    </table>
</form>

<?php
if (isset($_POST['tinh'])) {
    $so1 = $_POST['so1'];
    $so2 = $_POST['so2'];
    $pheptinh = $_POST['pheptinh'];

    $ketqua = "";
    $tenpt = "";

    switch ($pheptinh) {
        case "cong":
            $ketqua = $so1 + $so2;
            $tenpt = "Cộng";
            break;
        case "tru":
            $ketqua = $so1 - $so2;
            $tenpt = "Trừ";
            break;
        case "nhan":
            $ketqua = $so1 * $so2;
            $tenpt = "Nhân";
            break;
        case "chia":
            $tenpt = "Chia";
            $ketqua = ($so2 != 0) ? $so1 / $so2 : "Không thể chia cho 0";
            break;
    }

    echo "<h3>KẾT QUẢ</h3>";
    echo "<table border='1' style='margin:20px auto; font-size:22px; border:2px solid black;'>
            <tr><td style='padding:14px 20px;'>Phép tính</td><td style='padding:14px 20px;'>$tenpt</td></tr>
            <tr><td style='padding:14px 20px;'>Số 1</td><td style='padding:14px 20px;'>$so1</td></tr>
            <tr><td style='padding:14px 20px;'>Số 2</td><td style='padding:14px 20px;'>$so2</td></tr>
            <tr><td style='padding:14px 20px;'>Kết quả</td><td style='padding:14px 20px;'>$ketqua</td></tr>
          </table>";
}
?>

</body>
</html>
