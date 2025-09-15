<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Aksesoris</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow p-4">
    <h2 class="mb-4">Tambah Aksesoris</h2>
    <form action="" method="post">
      <div class="mb-3">
        <label class="form-label">Nama Aksesoris</label>
        <input type="text" name="nama_aksesoris" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" required>
      </div>
      <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

<?php
if(isset($_POST['simpan'])){
  $nama = $_POST['nama_aksesoris'];
  $kategori = $_POST['kategori'];
  $harga = $_POST['harga'];
  $stok = $_POST['stok'];
  
  mysqli_query($koneksi, "INSERT INTO aksesoris (nama_aksesoris, kategori, harga, stok) 
    VALUES ('$nama','$kategori','$harga','$stok')");
    
  echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
}
?>
</body>
</html>
