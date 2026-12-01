<?php
// Soal 3 - Simulasi Pertumbuhan Saldo Tabungan Anak

// Fungsi bonus: 5% dari setoran jika setoran mencapai batas tertentu
function hitungBonus($setoran, $batas)
{
    if ($setoran >= $batas) {
        return $setoran * 0.05;
    }
    return 0;
}

function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ",", ".");
}

// ===== Input (ubah sesuai kebutuhan) =====
$saldo        = 100000;   // saldo awal
$setoranAwal  = 50000;    // setoran bulan pertama
$kenaikan     = 10000;    // setoran naik tiap bulan
$batasBonus   = 100000;   // batas setoran untuk mendapat bonus
$jumlahBulan  = 8;

echo "<pre>";
echo "=== SIMULASI TABUNGAN ANAK ===\n";
echo "Saldo awal  : " . rupiah($saldo) . "\n";
echo "Batas bonus : setoran >= " . rupiah($batasBonus) . " (bonus 5%)\n\n";

for ($bulan = 1; $bulan <= $jumlahBulan; $bulan++) {
    $setoran = $setoranAwal + ($bulan - 1) * $kenaikan;
    $bonus   = hitungBonus($setoran, $batasBonus);
    $saldo  += $setoran + $bonus;

    echo "Bulan ke-$bulan | Setoran: " . rupiah($setoran)
        . " | Bonus: " . rupiah($bonus)
        . " | Saldo: " . rupiah($saldo) . "\n";
}

echo "\nSaldo akhir setelah $jumlahBulan bulan: " . rupiah($saldo) . "\n";
echo "</pre>";
