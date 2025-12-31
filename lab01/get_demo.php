<?php
// 1. Kiểm tra xem cả hai tham số name và age có tồn tại trên URL không
if (isset($_GET['name']) && isset($_GET['age'])) {
    
    // 2. Đọc dữ liệu từ URL
    $name = $_GET['name'];
    $age = $_GET['age'];

    // 3. Sử dụng htmlspecialchars() để bảo mật và in ra màn hình
    // Việc này giúp tránh các lỗi hiển thị ký tự đặc biệt hoặc tấn công XSS
    echo "<h2>Kết quả GET:</h2>";
    echo "Xin chào " . htmlspecialchars($name) . ", tuổi: " . htmlspecialchars($age);

} else {
    // 4. Nếu thiếu tham số, hiển thị hướng dẫn
    echo "<h2>Thông báo: Thiếu tham số dữ liệu!</h2>";
    echo "<p>Vui lòng nhập đầy đủ tham số <b>name</b> và <b>age</b> trên URL.</p>";
    echo "<p><i>Hướng dẫn URL mẫu:</i> <code>get_demo.php?name=An&age=20</code></p>";
}
?>