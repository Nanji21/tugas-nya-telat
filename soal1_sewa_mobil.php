<?php
// Soal 1 - Biaya Sewa Mobil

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

// Fungsi menghitung diskon: 10% jika sewa lebih dari 3 hari
function hitungDiskon($lamaSewa, $subtotal)
{
    if ($lamaSewa > 3) {
        return $subtotal * 0.10;
    }
    return 0;
}

function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ",", ".");
}

// ===== Input (ubah sesuai kebutuhan) =====
$jenis    = "SUV";
$lamaSewa = 5;

$tarif = tarifHarian($jenis);

echo "<pre>";
if ($tarif == 0) {
    echo "Jenis kendaraan tidak tersedia.";
} else {
    echo "=== RINCIAN SEWA MOBIL ===\n";
    echo "Jenis kendaraan : $jenis\n";
    echo "Tarif per hari  : " . rupiah($tarif) . "\n";
    echo "Lama sewa       : $lamaSewa hari\n\n";

    $subtotal = 0;
    for ($hari = 1; $hari <= $lamaSewa; $hari++) {
        $subtotal += $tarif;
        echo "Hari ke-$hari : " . rupiah($tarif)
            . "  (akumulasi: " . rupiah($subtotal) . ")\n";
    }

    $diskon = hitungDiskon($lamaSewa, $subtotal);
    $total  = $subtotal - $diskon;

    echo "\nSubtotal        : " . rupiah($subtotal) . "\n";
    echo "Diskon          : " . rupiah($diskon);
    echo ($diskon > 0) ? " (10%)\n" : " (tidak ada)\n";
    echo "TOTAL BAYAR     : " . rupiah($total) . "\n";
}
echo "</pre>";
