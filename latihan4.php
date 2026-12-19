<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Latihan 4 - Function</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Latihan 4: Membuat Function</h1>

  <?php
  function hitungDiskon($harga, $persen) {
      $potongan = $harga * ($persen / 100);
      return $harga - $potongan;
  }

  function hitungLuasPersegiPanjang($panjang, $lebar) {
      return $panjang * $lebar;
  }

  function tentukanKelulusan($nilai, $batas = 75) {
      return $nilai >= $batas ? "Lulus" : "Tidak lulus";
  }

  function formatRupiah($angka) {
      return "Rp" . number_format($angka, 0, ",", ".");
  }

  $hargaAkhir = hitungDiskon(150000, 10);
  echo "<p>Harga setelah diskon: " . formatRupiah($hargaAkhir) . "</p>";
  echo "<p>Luas persegi panjang 8 x 4: " . hitungLuasPersegiPanjang(8, 4) . " satuan</p>";
  echo "<p>Nilai 78: " . tentukanKelulusan(78) . "</p>";
  echo "<p>Nilai 60: " . tentukanKelulusan(60) . "</p>";
  ?>

  <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>
