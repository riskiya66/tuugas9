<?php 
include 'koneksi.php'; 
$id = $_GET['id'];

// jalankan query hapus
mysqli_query($koneksi, "DELETE FROM aksesoris WHERE id_aksesoris='$id'");

// balik lagi ke index
echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
?>
