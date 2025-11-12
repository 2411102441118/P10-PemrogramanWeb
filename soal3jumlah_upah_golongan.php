<?php
$jamKerja = $_POST['jam'];
$golongan = $_POST['golongan'];

switch ($golongan) {
    case 'A':
        $upahNormalPerJam = 4000;
        break;
    case 'B':
        $upahNormalPerJam = 5000;
        break;
    case 'C':
        $upahNormalPerJam = 6000;
        break;
    case 'D':
        $upahNormalPerJam = 7500;
        break;
    default:
        $upahNormalPerJam = 0;
}
$upahLemburPerJam = 3000;

if ($jamKerja > 48) {
    $jamLembur = $jamKerja - 48;
    $upah = (48 * $upahNormalPerJam) + ($jamLembur * $upahLemburPerJam);
} else {
    $upah = $jamKerja * $upahNormalPerJam;
}

echo "Jumlah upah yang diterima golongan $golongan: Rp. $upah";
?>