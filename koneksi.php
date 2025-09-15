<?php
// Konfigurasi koneksi
$host     = "localhost"; 
$user     = "xirpl3-27";     
$password = "0099460399";          
$dbname   = "db_xirpl3-27_1";   

// Buat koneksi
$koneksi = mysqli_connect($host, $user, $password, $dbname);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
