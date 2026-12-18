<?php
// LEVEL 3 - Rekap + Function

// 1. Data nilai siswa
$siswa = [
    "Raka" => [88, 76, 92],
    "Sinta" => [65, 70, 60],
    "Fajar" => [95, 90, 98],
    "Maya" => [72, 68, 80]
];

// 2. Function menghitung rata-rata
function hitungRata($nilai) {
    return array_sum($nilai) / count($nilai);
}

// 3. Function menentukan grade
function tentukanGrade($rata) {
    if ($rata >= 85) {
        return "A";
    } elseif ($rata >= 75) {
        return "B";
    } else {
        return "C";
    }
}

// 4. Variabel untuk rekap kelas
$total_rata = 0;
$nilai_tertinggi = 0;
$siswa_tertinggi = "";

// 5. Menampilkan nilai setiap siswa
foreach ($siswa as $nama => $nilai) {

    $rata = hitungRata($nilai);
    $grade = tentukanGrade($rata);

    if ($rata >= 75) {
        $status = "Lulus";
    } else {
        $status = "Belum Lulus";
    }

    echo "$nama | ";
    echo number_format($rata, 2) . " | ";
    echo "$grade | $status<br>";

    // Menghitung rata-rata kelas
    $total_rata += $rata;

    // Mencari nilai tertinggi
    if ($rata > $nilai_tertinggi) {
        $nilai_tertinggi = $rata;
        $siswa_tertinggi = $nama;
    }
}

// 6. Menghitung rata-rata kelas
$rata_kelas = $total_rata / count($siswa);

// 7. Menampilkan hasil akhir
echo "<br>";
echo "Rata-rata kelas: " .
     number_format($rata_kelas, 2) . "<br>";

echo "Tertinggi: $siswa_tertinggi (" .
     number_format($nilai_tertinggi, 2) . ")";
?>
