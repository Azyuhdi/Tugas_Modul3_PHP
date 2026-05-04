<?php
// input
$r = 7;      // jari-jari
$t = 10;     // tinggi
$s = 12;     // garis pelukis

$phi = 3.14;

// perhitungan
$luasAlas = $phi * $r * $r;
$luasPermukaan = ($phi * $r * $r) + ($phi * $r * $s);
$volume = (1/3) * $phi * $r * $r * $t;

// output
echo "Jari-jari = $r <br>";
echo "Tinggi = $t <br>";
echo "Garis pelukis = $s <br><br>";

echo "Luas Alas = $luasAlas <br>";
echo "Luas Permukaan = $luasPermukaan <br>";
echo "Volume = $volume <br>";
?>