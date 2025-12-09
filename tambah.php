<?php include "connect.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Buku</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h2>Tambah Buku</h2>

  <?php
  if (isset($_POST['submit'])) {
      $title = $_POST['title'];
      $year = $_POST['year'];
      $publisher = $_POST['publisher'];
      $pages = $_POST['pages'];

      if ($title && $year && $publisher && $pages) {
          mysqli_query($conn, "INSERT INTO books (title, year, publisher, pages)
                                 VALUES ('$title', '$year', '$publisher', '$pages')");
          echo "<script>alert('Buku berhasil ditambahkan!'); window.location='index.php';</script>";
      } else {
          echo "<p style='color:red'>Semua field harus diisi!</p>";
      }
  }
  ?>

  <form method="POST">
      <input type="text" name="title" placeholder="Judul Buku" required>
      <input type="number" name="year" placeholder="Tahun Terbit" required>
      <input type="text" name="publisher" placeholder="Penerbit" required>
      <input type="number" name="pages" placeholder="Jumlah Halaman" required>
      <button type="submit" name="submit">Simpan</button>
      <a href="index.php"><button type="button">Kembali</button></a>
  </form>

</div>

</body>
</html>
