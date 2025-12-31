<?php
// Biến lưu trữ thông báo lỗi
$error = "";
$show_result = false;

// Kiểm tra xem người dùng đã nhấn Submit (gửi dữ liệu POST) chưa
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Đọc dữ liệu từ mảng $_POST
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? 'Chưa chọn';
    $hobbies = $_POST['hobbies'] ?? []; // Checkbox trả về một mảng

    // Kiểm tra tính hợp lệ
    if (empty($fullname) || empty($email)) {
        $error = "Lỗi: Bạn phải nhập đầy đủ Họ tên và Email!";
    } else {
        $show_result = true;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký thành viên - EAUT</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 20px; }
        .error { color: red; font-weight: bold; }
        .result { background: #f4f4f4; padding: 15px; border-left: 5px solid #28a745; }
        form div { margin-bottom: 10px; }
    </style>
</head>
<body>

    <h2>Bộ môn Công nghệ phần mềm - Khoa CNTT - Đại học Công nghệ Đông Á</h2>
    <hr>

    <?php if ($show_result): ?>
        <div class="result">
            <h3>Kết quả đăng ký:</h3>
            <ul>
                <li><strong>Họ tên:</strong> <?php echo htmlspecialchars($fullname); ?></li>
                <li><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></li>
                <li><strong>Giới tính:</strong> <?php echo htmlspecialchars($gender); ?></li>
                <li><strong>Sở thích:</strong> 
                    <?php 
                        if (!empty($hobbies)) {
                            echo htmlspecialchars(implode(", ", $hobbies));
                        } else {
                            echo "Không có";
                        }
                    ?>
                </li>
            </ul>
            <a href="register.php">Quay lại Form</a>
        </div>
    <?php else: ?>

        <h3>Form Đăng ký</h3>
        <?php if ($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div>
                <label>Họ tên:</label><br>
                <input type="text" name="fullname" value="<?php echo htmlspecialchars($fullname ?? ''); ?>">
            </div>

            <div>
                <label>Email:</label><br>
                <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>">
            </div>

            <div>
                <label>Giới tính:</label><br>
                <input type="radio" name="gender" value="Nam"> Nam
                <input type="radio" name="gender" value="Nữ"> Nữ
            </div>

            <div>
                <label>Sở thích:</label><br>
                <input type="checkbox" name="hobbies[]" value="Lập trình"> Lập trình
                <input type="checkbox" name="hobbies[]" value="Đọc sách"> Đọc sách
                <input type="checkbox" name="hobbies[]" value="Thể thao"> Thể thao
            </div>

            <button type="submit">Gửi thông tin (Submit)</button>
        </form>
    <?php endif; ?>

</body>
</html>