<?php
include 'db/koneksi.php';
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$query = "SELECT * FROM ebooks WHERE judul LIKE '%$keyword%' OR penulis LIKE '%$keyword%' OR kategori LIKE '%$keyword%' ORDER BY tanggal_upload DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Koleksi E-Book</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #e0f2f1, #f0fdf4, #e0f2fe);
      font-family: 'Segoe UI', sans-serif;
      color: #1f2937;
    }

    .container-box {
      max-width: 1000px;
      margin: 60px auto;
      background-color: #ffffff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    h2 {
      font-weight: 700;
      color: #16a34a;
      text-align: center;
      margin-bottom: 30px;
    }

    .btn-secondary {
      background-color: #dcfce7;
      color: #15803d;
      border: none;
    }

    .btn-secondary:hover {
      background-color: #bbf7d0;
    }

    .btn-primary {
      background-color: #38bdf8;
      border: none;
    }

    .btn-primary:hover {
      background-color: #0ea5e9;
    }

    .input-group input {
      border-radius: 10px 0 0 10px;
      border: 1px solid #d1d5db;
    }

    .input-group .btn {
      border-radius: 0 10px 10px 0;
    }

    .table-container {
      margin-top: 30px;
    }

    .table {
      text-align: center;
      vertical-align: middle;
    }

    thead {
      background-color: #d1fae5;
      color: #065f46;
    }

    .table th, .table td {
      padding: 12px;
    }

    .no-data {
      color: #6b7280;
      font-style: italic;
    }

    .table-striped > tbody > tr:nth-child(odd) {
      background-color: #f8fafc;
    }

    @media (max-width: 576px) {
      .container-box {
        padding: 25px 20px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="container-box">
    <h2>📚 Koleksi E-Book Digital Sekolah</h2>

    <div class="mb-4 d-flex justify-content-start">
      <a href="index.php" class="btn btn-secondary">← Kembali ke Beranda</a>
    </div>

    <form method="GET">
      <div class="input-group mb-4 shadow-sm">
        <input type="text" name="keyword" class="form-control" placeholder="🔍 Cari judul, penulis, atau kategori..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit" class="btn btn-primary">Cari</button>
      </div>
    </form>

    <div class="table-container table-responsive">
      <table class="table table-bordered table-striped shadow-sm rounded">
        <thead>
          <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 30%;">Judul</th>
            <th style="width: 20%;">Penulis</th>
            <th style="width: 20%;">Kategori</th>
            <th style="width: 25%;">Tanggal Upload</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['judul']) ?></td>
              <td><?= htmlspecialchars($row['penulis']) ?></td>
              <td><?= htmlspecialchars($row['kategori']) ?></td>
              <td><?= date('d M Y', strtotime($row['tanggal_upload'])) ?></td>
            </tr>
          <?php endwhile; ?>
          <?php if (mysqli_num_rows($result) == 0): ?>
            <tr><td colspan="5" class="text-center no-data">📭 Tidak ada e-book ditemukan.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
