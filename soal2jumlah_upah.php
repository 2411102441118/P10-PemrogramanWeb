<?php
$jamKerja = $_POST['jam'];
$upahNormalPerJam = 3000;
$upahLemburPerJam = 5000;

if ($jamKerja > 48) {
    $jamLembur = $jamKerja - 48;
    $upah = (48 * $upahNormalPerJam) + ($jamLembur * $upahLemburPerJam);
} else {
    $upah = $jamKerja * $upahNormalPerJam;
}

echo "Jumlah upah yang diterima: Rp. $upah";
?>