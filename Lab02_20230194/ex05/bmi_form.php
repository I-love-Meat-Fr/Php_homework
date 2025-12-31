<?php
$ten = $_GET['ten'] ?? '';
$chieuCao = $_GET['chieuCao'] ?? '';
$canNang = $_GET['canNang'] ?? '';
$errors = [];

if($_GET){
    if(empty($ten)) $errors[] = "Tên không được để trống";
    if(!is_numeric($chieuCao) || $chieuCao <= 0) $errors[] = "Chiều cao phải > 0";
    if(!is_numeric($canNang) || $canNang <= 0) $errors[] = "Cân nặng phải > 0";

    if(empty($errors)){
        $bmi = round($canNang / ($chieuCao ** 2), 2);
        if($bmi < 18.5) $phanLoai = "Gầy";
        elseif($bmi < 25) $phanLoai = "Bình thường";
        elseif($bmi < 30) $phanLoai = "Thừa cân";
        else $phanLoai = "Béo phì";
        echo "Tên: $ten<br>BMI: $bmi<br>Phân loại: $phanLoai";
    } else {
        foreach($errors as $e) echo $e . "<br>";
    }
}
?>
<form method="get">
Tên: <input type="text" name="ten" value="<?= htmlspecialchars($ten) ?>"><br>
Chiều cao (m): <input type="text" name="chieuCao" value="<?= htmlspecialchars($chieuCao) ?>"><br>
Cân nặng (kg): <input type="text" name="canNang" value="<?= htmlspecialchars($canNang) ?>"><br>
<input type="submit" value="Tính BMI">
</form>
