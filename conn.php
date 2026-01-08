<?php
    $koneksi = mysqli_connect("localhost","root","","dbhimpunan");
    if  (!$koneksi) {
        die("Koneksi GAGAL");
    } else {
        echo "Koneksi BERHASIL";
    }
?>