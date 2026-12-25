<?php

require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/views/header.php';

?>

<section class="content">

    <h2>Pengujian Function PHP</h2>

    <h3>1. Konversi Celsius ke Fahrenheit</h3>
    <?php
    echo "30 Celsius = ";
    echo konversiCelciusKeFahrenheit(30);
    echo " Fahrenheit";
    ?>

    <h3>2. Menentukan Status Nilai</h3>
    <?php
    echo "Nilai 90 mendapatkan predikat: ";
    echo tentukanStatusNilai(90);
    ?>

    <h3>3. Menghitung Total Belanja</h3>
    <?php
    echo "Total belanja: ";
    echo "Rp " . number_format(hitungTotal(15000, 3), 0, ',', '.');
    ?>

    <h3>4. Format Rupiah</h3>
    <?php
    echo formatRupiah(250000);
    ?>

    <h3>5. Menghitung Diskon</h3>
    <?php
    echo "Diskon 10% dari Rp 200.000 adalah ";
    echo formatRupiah(hitungDiskon(200000));
    ?>

    <h3>6. Validasi Email</h3>
    <?php
    $email = "mahasiswa@gmail.com";

    if (validasiEmail($email)) {
    echo "Email valid";
    } else {
    echo "Email tidak valid";
    }
    ?>

    <h3>7. Meringkas Teks</h3>
    <?php
    $teks = "PHP Modular membantu programmer membuat aplikasi yang lebih terstruktur dan mudah dikembangkan.";

    echo ringkasTeks($teks, 50);
    ?>

    
</section>

<?php require_once __DIR__ . '/views/footer.php'; ?>