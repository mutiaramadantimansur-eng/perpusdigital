<?php
include 'db/koneksi.php';

// Ambil data jurusan
$jurusan_result = $conn->query("SELECT * FROM jurusan ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Tambah E-Book</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow p-4">
    <h3 class="mb-4 text-center">📘 Tambah E-Book Baru</h3>
    <form action="proses_tambah_ebook.php" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="judul" class="form-label">Judul E-Book</label>
        <input type="text" name="judul" id="judul" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="jurusan_id" class="form-label">Pilih Jurusan</label>
        <select name="jurusan_id" id="jurusan_id" class="form-select" required>
          <option value="">-- Pilih Jurusan --</option>
          <?php while($j = $jurusan_result->fetch_assoc()): ?>
            <option value="<?= $j['id'] ?>"><?= htmlspecialchars($j['nama']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="mb-3">
        <label for="file" class="form-label">Upload File E-Book (PDF)</label>
        <input type="file" name="file" id="file" accept="application/pdf" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>
</body>
</html>
