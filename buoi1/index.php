<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ Bài tập PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e3f2fd; /* nền trang xanh nhạt */
            text-align: center;
            margin: 0;
            padding: 0;
        }
        h1 {
            color: #333;
            margin-top: 40px;
        }
        .menu {
            margin-top: 50px;
            background-color: #ffffff; /* nền menu trắng */
            display: inline-block;
            padding: 40px 30px;
            border-radius: 30px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        .menu a {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 20px 30px;
            margin: 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 18px;
            transition: 0.3s;
            min-width: 250px; /* chiều rộng tối thiểu */
            text-align: center;
        }
        .menu a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>📚 Bài tập PHP Căn bản</h1>
    <div class="menu">
        <a href="bai1.php">Bài 1: Hello World</a>
        <a href="bai2.php">Bài 2: Bảng sách + Phân trang</a>
        <a href="bai3.php">Bài 3: Các phép tính số học</a>
    </div>
</body>
</html>
