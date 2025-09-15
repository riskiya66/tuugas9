<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Aksesoris</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="mb-4 text-center">Data Aksesoris</h2>
  <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Aksesoris</a>
  <table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nama Aksesoris</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $result = mysqli_query($koneksi, "SELECT * FROM aksesoris");
      while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
          <td>{$row['id_aksesoris']}</td>
          <td>{$row['nama_aksesoris']}</td>
          <td>{$row['kategori']}</td>
          <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
          <td>{$row['stok']}</td>
          <td>
            <a href='edit.php?id={$row['id_aksesoris']}' class='btn btn-warning btn-sm'>Edit</a>
            <a href='hapus.php?id={$row['id_aksesoris']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin hapus data?')\">Hapus</a>
          </td>
        </tr>";
      }
      ?>
    </tbody>
  </table>
</div>

</body>
</html>
