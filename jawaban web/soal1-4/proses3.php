<?php

$jam = $_POST['jam'];
$gol = $_POST['gol'];

switch ($gol) {
    case "A": $upah = 4000; break;
    case "B": $upah = 5000; break;
    case "C": $upah = 6000; break;
    case "D": $upah = 7500; break;
}

$lembur = 3000;

if ($jam > 48) {
    $lebih = $jam - 48;
    $total = (48 * $upah) + ($lebih * $lembur);
} else {
    $total = $jam * $upah;
}

echo "Golongan: $gol<br>";
echo "Total Upah: Rp " . number_format($total, 0, ',', '.');

?>
