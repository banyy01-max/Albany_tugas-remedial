<?php

$buku = 5000;
$jumlah_buku = 4;

$pulpen = 3000;
$jumlah_pulpen = 3;

$penggaris = 4000;
$jumlah_penggaris = 2;

$total_buku = $buku * $jumlah_buku;
$total_pulpen = $pulpen * $jumlah_pulpen;
$total_penggaris = $penggaris * $jumlah_penggaris;

$subtotal = $total_buku + $total_pulpen + $total_penggaris;

if ($subtotal >= 30000) {
    $diskon = $subtotal * 10 / 100;
} else {
    $diskon = 0;
}

$total_bayar = $subtotal - $diskon;

echo "Subtotal: " . $subtotal . "<br>";
echo "Diskon: " . $diskon . "<br>";
echo "Total bayar: " . $total_bayar;
?>