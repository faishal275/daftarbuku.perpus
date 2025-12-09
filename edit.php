<?php include "connect.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Buku</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h2> Edit Buku</h2>

  <?php
  $id = $_GET['id'];
  $query = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
  $data = mysqli_fetch_array($query);

  if (isset($_POST['update'])) {
      $title = $_POST['title'];
      $year = $_POST['year'];
      $publisher = $_POST['publisher'];
      $pages = $_POST['pages'];

      mysqli_query($conn,
      "UPDATE books SET 
        title='$title', 
        year='$year', 
        publisher='$publisher', 
        pages='$pages'
      WHERE id=$id");

      echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
  }
  ?>

  <form method="POST">
      <input type="text" name="title" value="<?= $data['title']; ?>" required>
      <input type="number" name="year" value="<?= $data['year']; ?>" required>
      <input type="text" name="publisher" value="<?= $data['publisher']; ?>" required>
      <input type="number" name="pages" value="<?= $data['pages']; ?>" required>

      <button type="submit" name="update">Update</button>
      <a href="index.php"><button type="button">Kembali</button></a>
  </form>

</div>

</body>
</html>
