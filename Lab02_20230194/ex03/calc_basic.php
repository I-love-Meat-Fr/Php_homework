<?php
$a = 10;
$b = 3;

echo "Tổng: " . ($a + $b) . "<br>";
echo "Hiệu: " . ($a - $b) . "<br>";
echo "Tích: " . ($a * $b) . "<br>";
echo "Thương: " . ($a / $b) . "<br>";
echo "Chia lấy dư: " . ($a % $b) . "<br>";

$msg = "So sánh: ";
$msg .= '"5" == 5: ' . ("5" == 5 ? 'true' : 'false') . "<br>";
$msg .= '"5" === 5: ' . ("5" === 5 ? 'true' : 'false') . "<br>";

echo $msg;

//Giải thích:  == so sánh giá trị, === so sánh cả kiểu dữ liệu
?>
