<?php
// Soal 3: Simulasi pertumbuhan saldo tabungan anak per bulan

// Fungsi menghitung bonus saldo jika setoran mencapai batas tertentu
function hitungBonus($setoran)
{
    if ($setoran >= 500000) {
        return 25000;
    } elseif ($setoran >= 200000) {
        return 10000;
    } else {
        return 0;
    }
}

function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ",", ".");
}

// ===== Input (ubah sesuai kebutuhan) =====
$saldoAwal      = 100000;
$setoranBulanan = 250000;
$jumlahBulan    = 6;

$saldo = $saldoAwal;
$bonus = hitungBonus($setoranBulanan);

echo "=== SIMULASI TABUNGAN ANAK ===" . PHP_EOL;
echo "Saldo awal      : " . rupiah($saldoAwal) . PHP_EOL;
echo "Setoran/bulan   : " . rupiah($setoranBulanan) . PHP_EOL;
echo "Bonus/bulan     : " . rupiah($bonus) . PHP_EOL;
echo "------------------------------" . PHP_EOL;

for ($bulan = 1; $bulan <= $jumlahBulan; $bulan++) {
    $saldoSebelum = $saldo;
    $saldo += $setoranBulanan + $bonus;

    echo "Bulan ke-$bulan : " . rupiah($saldoSebelum)
        . " + " . rupiah($setoranBulanan)
        . " + bonus " . rupiah($bonus)
        . " = " . rupiah($saldo) . PHP_EOL;
}

echo "------------------------------" . PHP_EOL;
echo "SALDO AKHIR (bulan ke-$jumlahBulan): " . rupiah($saldo) . PHP_EOL;
