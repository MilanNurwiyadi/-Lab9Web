<?php

// Function konversi Celsius ke Fahrenheit
function konversiCelciusKeFahrenheit($c) {
    return ($c * 9/5) + 32;
}

// Function menentukan status nilai
function tentukanStatusNilai($nilai) {
    if ($nilai >= 85) {
        return "A";
    } elseif ($nilai >= 75) {
        return "B";
    } elseif ($nilai >= 65) {
        return "C";
    } elseif ($nilai >= 50) {
        return "D";
    } else {
        return "E";
    }
}

// Function menghitung total belanja
function hitungTotal($harga, $jumlah) {
    return $harga * $jumlah;
}

// Function format Rupiah
function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Function menghitung diskon
function hitungDiskon(float $harga, float $persen = 10): float {
    return $harga * ($persen / 100);
}

// Function validasi email
function validasiEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Function meringkas teks
function ringkasTeks(string $teks, int $maks = 50): string {
    if (strlen($teks) <= $maks) {
        return $teks;
    }

    return substr($teks, 0, $maks) . '...';
}

?>