<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Latihan 5 - Form GET</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Latihan 5: Memproses Form dengan GET</h1>

  <form method="GET" action="">
    <label for="kata">Kata kunci:</label>
    <input id="kata" name="kata" type="text">
    <button type="submit">Cari</button>
  </form>

  <?php
  $dataMahasiswa = ["Alya", "Bima", "Citra", "Doni", "Eka", "Fajar", "Gita"];
  if (isset($_GET["kata"])) {
      $kata = trim($_GET["kata"]);
      echo "<p>Kata kunci: " . htmlspecialchars($kata, ENT_QUOTES, "UTF-8") . "</p>";

      if ($kata === "") {
          echo "<p>Masukkan kata kunci terlebih dahulu.</p>";
      } else {
          $hasil = array_filter($dataMahasiswa, function ($nama) use ($kata) {
              return stripos($nama, $kata) !== false;
          });

          if ($hasil) {
              echo "<p>Ditemukan " . count($hasil) . " data:</p><ul>";
              foreach ($hasil as $nama) {
                  echo "<li>" . htmlspecialchars($nama) . "</li>";
              }
              echo "</ul>";
          } else {
              echo "<p>Tidak ada nama yang cocok.</p>";
          }
      }
  }
  ?>

  <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>
