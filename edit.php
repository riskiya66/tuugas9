<?php 
include 'koneksi.php'; 
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM aksesoris WHERE id_aksesoris='$id'");
$row = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Aksesoris</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow p-4">
    <h2 class="mb-4">Edit Aksesoris</h2>
    <form action="" method="post">
      <input type="hidden" name="id_aksesoris" value="<?= $row['id_aksesoris'] ?>">
      <div class="mb-3">
        <label class="form-label">Nama Aksesoris</label>
        <input type="text" name="nama_aksesoris" class="form-control" value="<?= $row['nama_aksesoris'] ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" class="form-control" value="<?= $row['kategori'] ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" value="<?= $row['harga'] ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" value="<?= $row['stok'] ?>" required>
      </div>
      <button type="submit" name="update" class="btn btn-primary">Update</button>
      <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>

<?php
if(isset($_POST['update'])){
  $id = $_POST['id_aksesoris'];
  $nama = $_POST['nama_aksesoris'];
  $kategori = $_POST['kategori'];
  $harga = $_POST['harga'];
  $stok = $_POST['stok'];

  mysqli_query($koneksi, "UPDATE aksesoris SET 
    nama_aksesoris='$nama', 
    kategori='$kategori', 
    harga='$harga', 
    stok='$stok' 
    WHERE id_aksesoris='$id'");

  echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
}
?>
</body>
</html>
