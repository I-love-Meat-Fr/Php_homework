<?php
if(!isset($_GET['a'], $_GET['b'], $_GET['op'])) {
    echo "Cú pháp URL: calc_get.php?a=10&b=3&op=add|sub|mul|div";
    exit;
}

$a = (float)$_GET['a'];
$b = (float)$_GET['b'];
$op = $_GET['op'];

if($op === "div" && $b == 0){
    echo "Không thể chia cho 0";
    exit;
}

switch($op){
    case "add": $result = $a + $b; $symbol = "+"; break;
    case "sub": $result = $a - $b; $symbol = "-"; break;
    case "mul": $result = $a * $b; $symbol = "*"; break;
    case "div": $result = $a / $b; $symbol = "/"; break;
    default: echo "Phép toán không hợp lệ"; exit;
}

echo "$a $symbol $b = $result";
?>
