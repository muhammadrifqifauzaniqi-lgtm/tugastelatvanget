<?php
// Soal 2: Total gaji dan bonus lembur karyawan selama beberapa hari kerja

// Fungsi menentukan uang lembur harian berdasarkan golongan
function uangLembur($golongan)
{
    if ($golongan == "A") {
        return 100000;
    } elseif ($golongan == "B") {
        return 75000;
    } elseif ($golongan == "C") {
        return 50000;
    } else {
        return 0;
    }
}

function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ",", ".");
}

// ===== Input (ubah sesuai kebutuhan) =====
$nama       = "Budi";
$golongan   = "B";      // A, B, atau C
$gajiHarian = 150000;   // gaji pokok per hari
$jumlahHari = 6;        // jumlah hari kerja
$hariLembur = [2, 4, 5]; // hari ke berapa karyawan lembur

$lembur = uangLembur($golongan);

echo "=== PERHITUNGAN GAJI & LEMBUR ===" . PHP_EOL;
echo "Nama      : $nama" . PHP_EOL;
echo "Golongan  : $golongan" . PHP_EOL;
echo "Gaji/hari : " . rupiah($gajiHarian) . PHP_EOL;
echo "Lembur/hari: " . rupiah($lembur) . PHP_EOL;
echo "---------------------------------" . PHP_EOL;

$totalGaji   = 0;
$totalLembur = 0;

for ($hari = 1; $hari <= $jumlahHari; $hari++) {
    $totalGaji += $gajiHarian;

    if (in_array($hari, $hariLembur)) {
        $totalLembur += $lembur;
        $ket = "lembur +" . rupiah($lembur);
    } else {
        $ket = "tanpa lembur";
    }

    echo "Hari ke-$hari : gaji " . rupiah($gajiHarian) . " ($ket)" . PHP_EOL;
}

echo "---------------------------------" . PHP_EOL;
echo "Total gaji pokok : " . rupiah($totalGaji) . PHP_EOL;
echo "Total bonus lembur: " . rupiah($totalLembur) . PHP_EOL;
echo "TOTAL DITERIMA   : " . rupiah($totalGaji + $totalLembur) . PHP_EOL;
