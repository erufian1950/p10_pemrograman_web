<?php

$bulan = $_POST['bulan'];

switch ($bulan) {
    case 1: case 3: case 5: case 7: case 8: case 10: case 12:
        $hari = 31;
        break;

    case 4: case 6: case 9: case 11:
        $hari = 30;
        break;

    case 2:
        $hari = 28; // sesuai soal tanpa cek kabisat
        break;

    default:
        $hari = "Input bulan tidak valid";
}

echo "Jumlah hari pada bulan ke-$bulan adalah $hari hari.";

?>
