<?php
$data = null;
$error = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $nim = trim($_POST["nim"] ?? "");
    $prodi = trim($_POST["prodi"] ?? "");
    $semesterInput = $_POST["semester"] ?? "";
    $email = trim($_POST["email"] ?? "");
   
    if ($nama === "") $error[] = "Nama wajib diisi.";
    if ($nim === "") {
        $error[] = "NIM wajib diisi.";
    } elseif (!ctype_digit($nim) || strlen($nim) !== 8) {
        $error[] = "NIM harus berupa 8 digit angka.";
    }
    if ($prodi === "") $error[] = "Program studi wajib diisi.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Format email tidak valid.";
    }
    if (!ctype_digit((string)$semesterInput) ||
        (int)$semesterInput < 1 || (int)$semesterInput > 14) {
        $error[] = "Semester harus berupa angka 1–14.";
    }

    if (!$error) {
        $data = compact("nama", "nim", "prodi", "email");
        $data["semester"] = (int)$semesterInput;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Mini Project - Formulir Data Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Formulir Data Mahasiswa</h1>

  <form method="POST" action="">
    <label for="nama">Nama:</label>
    <input id="nama" name="nama" type="text" required>

    <label for="nim">NIM:</label>
    <input id="nim" name="nim" type="text" inputmode="numeric" required>

    <label for="prodi">Program Studi:</label>
    <input id="prodi" name="prodi" type="text" required>

    <label for="semester">Semester:</label>
    <input id="semester" name="semester" type="number" min="1" max="14" step="1" required>

    <label for="email">Email:</label>
    <input id="email" name="email" type="email" required>

    <div class="actions">
      <button type="submit">Kirim</button>
      <button type="reset">Reset</button>
    </div>
  </form>

  <?php if ($error): ?>
    <div class="error">
      <strong>Data belum valid:</strong>
      <ul>
        <?php foreach ($error as $pesan): ?>
          <li><?= htmlspecialchars($pesan) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php elseif ($data): ?>
    <h3>Ringkasan Data Mahasiswa</h3>
    <table>
      <tr><th>Nama</th><td><?= htmlspecialchars($data["nama"], ENT_QUOTES, "UTF-8") ?></td></tr>
      <tr><th>NIM</th><td><?= htmlspecialchars($data["nim"], ENT_QUOTES, "UTF-8") ?></td></tr>
      <tr><th>Program Studi</th><td><?= htmlspecialchars($data["prodi"], ENT_QUOTES, "UTF-8") ?></td></tr>
      <tr><th>Semester</th><td><?= $data["semester"] ?></td></tr>
      <tr><th>Email</th><td><?= htmlspecialchars($data["email"], ENT_QUOTES, "UTF-8") ?></td></tr>
    </table>
  <?php endif; ?>

  <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>
