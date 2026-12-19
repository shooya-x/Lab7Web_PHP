<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Latihan 3 - Perulangan dan Array</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Latihan 3: Perulangan dan Array</h1>

  <?php
  $mahasiswa = ["Alya", "Bima", "Citra", "Doni", "Eka", "Fajar", "Gita"];
  echo "<h3>Daftar Mahasiswa</h3><ol>";
  foreach ($mahasiswa as $nama) {
      echo "<li>" . htmlspecialchars($nama) . "</li>";
  }
  echo "</ol>";
  ?>

  <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>
