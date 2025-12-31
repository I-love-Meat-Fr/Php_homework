<?php
// Input: Bán kính r
// Output: Chu vi và Diện tích hình tròn
$r = 5;
define("PI", 3.14159);

$chuVi = 2 * PI * $r;
$dienTich = PI * pow($r, 2);

echo "<h3>Tính toán Hình Tròn (r = $r)</h3>";
echo "Chu vi: " . round($chuVi, 2) . "<br>";
echo "Diện tích: " . round($dienTich, 2) . "<br>";
?>