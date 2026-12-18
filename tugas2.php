<?php

$nilai = [78, 55, 90, 64, 82, 47];

$kkm = 75;

$lulus = 0;
$belum_lulus = 0;
$total_nilai = 0;

foreach ($nilai as $n) {

    $total_nilai += $n;

    if ($n >= $kkm) {
        echo "<span style='color: green;'>$n - Lulus</span><br>";
        $lulus++;
    } else {
        echo "<span style='color: orange;'>$n - Belum Lulus</span><br>";
        $belum_lulus++;
    }
}

$rata_rata = $total_nilai / count($nilai);

echo "<br>";
echo "Lulus: $lulus, Belum Lulus: $belum_lulus<br>";
echo "Rata-rata: " . number_format($rata_rata, 2);
?>