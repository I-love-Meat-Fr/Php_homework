<?php
// Input: Nhận giá trị a và b từ URL ($_GET)
// Output: Kết quả 4 phép tính cơ bản
$a = isset($_GET['a']) ? $_GET['a'] : 0;
$b = isset($_GET['b']) ? $_GET['b'] : 0;

echo "<h3>Máy tính cơ bản (GET)</h3>";
echo "Số a = $a, Số b = $b <br><br>";

if ($b != 0) {
    echo "Tổng: " . ($a + $b) . "<br>";
    echo "Hiệu: " . ($a - $b) . "<br>";
    echo "Tích: " . ($a * $b) . "<br>";
    echo "Thương: " . ($a / $b) . "<br>";
} else {
    echo "Vui lòng nhập b khác 0 để thực hiện phép chia.";
}
?>