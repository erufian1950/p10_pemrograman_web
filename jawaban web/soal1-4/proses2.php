<?php

$jam = $_POST['jam'];
$upah = 2000;
$lembur = 3000;

if ($jam > 48) {
    $lebih = $jam - 48;
    $total = (48 * $upah) + ($lebih * $lembur);
} else {
    $total = $jam * $upah;
}

echo "Total upah karyawan: Rp " . number_format($total, 0, ',', '.');

?>
