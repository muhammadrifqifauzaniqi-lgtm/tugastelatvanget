<?php
// Soal 1: Total biaya sewa mobil berdasarkan jenis kendaraan dan lama hari sewa

// Fungsi menentukan tarif harian berdasarkan jenis kendaraan
function tarifHarian($jenis)
{
    if ($jenis == "Sedan") {
        return 300000;
    } elseif ($jenis == "SUV") {
        return 500000;
    } else {
        return 0; // jenis tidak dikenal
    }
}

function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ",", ".");
}

// ===== Input (ubah sesuai kebutuhan) =====
$jenis    = "SUV";  // "Sedan" atau "SUV"
$lamaSewa = 5;      // dalam hari

$tarif = tarifHarian($jenis);

if ($tarif == 0) {
    echo "Jenis kendaraan tidak tersedia." . PHP_EOL;
} else {
    echo "=== RINCIAN SEWA MOBIL ===" . PHP_EOL;
    echo "Jenis kendaraan : $jenis" . PHP_EOL;
    echo "Tarif per hari  : " . rupiah($tarif) . PHP_EOL;
    echo "Lama sewa       : $lamaSewa hari" . PHP_EOL;
    echo "--------------------------" . PHP_EOL;

    $subtotal = 0;
    for ($hari = 1; $hari <= $lamaSewa; $hari++) {
        $subtotal += $tarif;
        echo "Hari ke-$hari : " . rupiah($tarif) . " (akumulasi: " . rupiah($subtotal) . ")" . PHP_EOL;
    }

    // Diskon 10% jika sewa lebih dari 3 hari
    $diskon = 0;
    if ($lamaSewa > 3) {
        $diskon = $subtotal * 0.10;
    }
    $total = $subtotal - $diskon;

    echo "--------------------------" . PHP_EOL;
    echo "Subtotal        : " . rupiah($subtotal) . PHP_EOL;
    echo "Diskon 10%      : " . rupiah($diskon) . PHP_EOL;
    echo "TOTAL BAYAR     : " . rupiah($total) . PHP_EOL;
}
