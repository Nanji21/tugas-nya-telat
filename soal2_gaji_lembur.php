<?php
// Soal 2 - Gaji dan Bonus Lembur Karyawan

// Gaji pokok harian berdasarkan golongan
function gajiHarian($golongan)
{
    if ($golongan == 1) {
        return 150000;
    } elseif ($golongan == 2) {
        return 200000;
    } elseif ($golongan == 3) {
        return 250000;
    } else {
        return 0;
    }
}

// Uang lembur per jam berdasarkan golongan
function uangLemburPerJam($golongan)
{
    if ($golongan == 1) {
        return 20000;
    } elseif ($golongan == 2) {
        return 30000;
    } elseif ($golongan == 3) {
        return 40000;
    } else {
        return 0;
    }
}

// Fungsi menentukan besar uang lembur harian
function uangLemburHarian($golongan, $jamLembur)
{
    return $jamLembur * uangLemburPerJam($golongan);
}

function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ",", ".");
}

// Simulasi jam lembur: kelipatan 3 = 3 jam, hari genap = 2 jam, selain itu tidak lembur
function jamLemburHari($hari)
{
    if ($hari % 3 == 0) {
        return 3;
    } elseif ($hari % 2 == 0) {
        return 2;
    }
    return 0;
}

// ===== Input (ubah sesuai kebutuhan) =====
$golongan  = 2;
$hariKerja = 6;

echo "<pre>";
if (gajiHarian($golongan) == 0) {
    echo "Golongan tidak valid (pilih 1, 2, atau 3).";
} else {
    $gajiPerHari  = gajiHarian($golongan);
    $totalGaji    = 0;
    $totalLembur  = 0;

    echo "=== PERHITUNGAN GAJI KARYAWAN ===\n";
    echo "Golongan   : $golongan\n";
    echo "Hari kerja : $hariKerja hari\n";
    echo "Gaji/hari  : " . rupiah($gajiPerHari) . "\n\n";

    for ($hari = 1; $hari <= $hariKerja; $hari++) {
        $jam    = jamLemburHari($hari);
        $lembur = uangLemburHarian($golongan, $jam);

        $totalGaji   += $gajiPerHari;
        $totalLembur += $lembur;

        echo "Hari ke-$hari | Lembur: $jam jam | Uang lembur: "
            . rupiah($lembur) . " | Gaji + lembur kumulatif: "
            . rupiah($totalGaji + $totalLembur) . "\n";
    }

    echo "\nTotal gaji pokok : " . rupiah($totalGaji) . "\n";
    echo "Total bonus lembur: " . rupiah($totalLembur) . "\n";
    echo "TOTAL DITERIMA   : " . rupiah($totalGaji + $totalLembur) . "\n";
}
echo "</pre>";
