<?php
// ============================================
// Contoh Lengkap PHP untuk Pemula
// Materi: Operator, Struktur Kontrol, Perulangan, dan Array
// ============================================
// Simpan file ini sebagai contoh.php lalu jalankan di server (XAMPP/Laragon/MAMP)
// atau lewat CLI: php contoh.php

// --------------------------------------------
// OPERATOR PERBANDINGAN & LOGIKA
// --------------------------------------------
echo "<h2>Operator Perbandingan & Logika</h2>";

$a = 5;
$b = 3;

// Operator Perbandingan
echo "<b>Perbandingan:</b><br>";
echo "\$a == \$b : ". var_export($a == $b, true) ."<br>";
echo "\$a != \$b : ". var_export($a != $b, true) ."<br>";
echo "\$a <  \$b : ". var_export($a < $b, true) ."<br>";
echo "\$a >  \$b : ". var_export($a > $b, true) ."<br>";
echo "\$a <= \$b : ". var_export($a <= $b, true) ."<br>";
echo "\$a >= \$b : ". var_export($a >= $b, true) ."<br><br>";

// Operator Logika
$x = true; $y = false;
echo "<b>Logika:</b><br>";
echo "\$x && \$y : ". var_export($x && $y, true) ."<br>";
echo "\$x || \$y : ". var_export($x || $y, true) ."<br>";
echo "! \$x : ". var_export(!$x, true) ."<br><br>";

// --------------------------------------------
// STRUKTUR KONTROL
// --------------------------------------------
echo "<h2>Struktur Kontrol</h2>";

// if
if ($a > $b) {
    echo "<p>\$a lebih besar dari \$b</p>";
}

// if-else
if ($a % 2 == 0) {
    echo "<p>\$a adalah genap</p>";
} else {
    echo "<p>\$a adalah ganjil</p>";
}

// if-elseif-else
$nilai = 78;
if ($nilai >= 85) {
    echo "<p>Grade: A</p>";
} elseif ($nilai >= 70) {
    echo "<p>Grade: B</p>";
} elseif ($nilai >= 60) {
    echo "<p>Grade: C</p>";
} else {
    echo "<p>Grade: D atau E</p>";
}

// switch-case
$hari = 3; // 1 = Senin, 2 = Selasa, 3 = Rabu, dst
echo "<p>";
switch ($hari) {
    case 1: echo "Hari: Senin"; break;
    case 2: echo "Hari: Selasa"; break;
    case 3: echo "Hari: Rabu"; break;
    default: echo "Hari: Lainnya";
}
echo "</p>";

// --------------------------------------------
// PERULANGAN
// --------------------------------------------
echo "<h2>Perulangan</h2>";

// for
echo "<b>For loop:</b><br>";
for ($i = 1; $i <= 5; $i++) {
    echo "Iterasi ke-$i<br>";
}

// while
echo "<br><b>While loop:</b><br>";
$j = 1;
while ($j <= 3) {
    echo "Iterasi ke-$j<br>";
    $j++;
}

// do-while
echo "<br><b>Do-While loop:</b><br>";
$k = 1;
do {
    echo "Iterasi ke-$k<br>";
    $k++;
} while ($k <= 2);

// --------------------------------------------
// ARRAY
// --------------------------------------------
echo "<h2>Array</h2>";

// Numerik
$buah = ["apel", "jeruk", "mangga"];
echo "<b>Array Numerik:</b><br>";
echo "<pre>"; print_r($buah); echo "</pre>";

// Asosiatif
$person = [
    "nama" => "Adit",
    "umur" => 20,
    "pekerjaan" => "Mahasiswa"
];
echo "<b>Array Asosiatif:</b><br>";
echo "<pre>"; print_r($person); echo "</pre>";

// foreach numerik
echo "<b>Foreach Numerik:</b><br>";
foreach ($buah as $index => $item) {
    echo "buah[$index] = $item<br>";
}

// foreach asosiatif
echo "<br><b>Foreach Asosiatif:</b><br>";
foreach ($person as $k => $v) {
    echo "person['$k'] = $v<br>";
}

// Multidimensi
$produk = [
    ["nama" => "Buku", "harga" => 50000],
    ["nama" => "Pulpen", "harga" => 3000],
    ["nama" => "Buku Latihan", "harga" => 45000]
];

echo "<br><b>Array Multidimensi:</b><br>";
foreach ($produk as $i => $item) {
    echo "Produk ke-".($i+1).": ".$item['nama']." (Rp".number_format($item['harga'],0,',','.').")<br>";
}

// Total harga
$total = 0;
foreach ($produk as $p) {
    $total += $p['harga'];
}
echo "<br>Total harga semua produk: Rp".number_format($total,0,',','.')."<br>";

// --------------------------------------------
// FUNGSI
// --------------------------------------------
function cek_umur_pekerjaan($data) {
    if (isset($data['umur']) && $data['umur'] >= 18 && $data['pekerjaan'] == 'Mahasiswa') {
        return true;
    }
    return false;
}

echo "<h2>Fungsi</h2>";
echo "cek_umur_pekerjaan(person) : ". var_export(cek_umur_pekerjaan($person), true) ."<br>";

echo "<h2>=== Selesai ===</h2>";
?>
