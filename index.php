<?php include "connect.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Perpustakaan Buku Modern</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h2>Daftar Buku Perpustakaan</h2>

  <?php
  $cek = mysqli_query($conn, "SELECT * FROM books LIMIT 1");
  if (mysqli_num_rows($cek) == 0) {
      mysqli_query($conn, "INSERT INTO books (title, year, publisher, pages) VALUES
      ('Pemrograman Web Dasar', 2022, 'Informatika Press', 250),
      ('Belajar MySQL Lengkap', 2021, 'Gramedia', 300),
      ('Algoritma & Struktur Data', 2023, 'Erlangga', 280),
      ('Dasar-Dasar PHP 8', 2020, 'Deepublish', 220)");
  }
  ?>

  <form method="GET">
    <input 
      type="text"
      name="search"
      class="search-box"
      placeholder="Cari judul buku..."
      value="<?php echo isset($_GET['search']) ? $_GET['search'] : '' ?>"
    >
  </form>

  <a href="tambah.php"><button> Tambah Buku Perpustakaan</button></a>
  <table>
    <thead>
      <tr>
        <th>Judul</th>
        <th>Tahun</th>
        <th>Penerbit</th>
        <th>Halaman</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $search = isset($_GET['search']) ? $_GET['search'] : "";
      $query = mysqli_query($conn,
      "SELECT * FROM books WHERE title LIKE '%$search%' ORDER BY id DESC");

      while($row = mysqli_fetch_array($query)) {
      ?>
      <tr>
        <td><?= $row['title']; ?></td>
        <td><?= $row['year']; ?></td>
        <td><?= $row['publisher']; ?></td>
        <td><?= $row['pages']; ?></td>
        <td>
          <a href="edit.php?id=<?= $row['id']; ?>"><button class="edit">Edit</button></a>
          <a href="hapus.php?id=<?= $row['id']; ?>"
             onclick="return confirm('Hapus buku ini?')">
             <button class="delete">Hapus</button>
          </a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>

</div>

</body>
</html>
