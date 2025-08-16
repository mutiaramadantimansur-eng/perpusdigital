<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Perpustakaan Digital Sekolah</title>

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

  <style>
    body {
      background: linear-gradient(to right, #e1f5fe, #fffde7);
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
    }

    .header {
      text-align: center;
      padding: 80px 20px 40px;
    }

    .header h1 {
      font-size: 2.5rem;
      font-weight: 700;
      color: #1a237e;
    }

    .header p {
      font-size: 1.1rem;
      color: #37474f;
      max-width: 720px;
      margin: 0 auto;
    }

    .menu-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: none;
      border-radius: 16px;
    }

    .menu-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .icon-circle {
      width: 50px;
      height: 50px;
      background-color: #f1f8e9;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      color: #1a237e;
      margin-bottom: 10px;
    }

    .menu-card h6 {
      font-size: 1rem;
    }

    .menu-card p {
      font-size: 0.85rem;
    }

    .btn-sm {
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="container">

    <!-- Header -->
    <div class="header">
      <h1>
        <i class="fas fa-book-open-reader me-2"></i>PUSDIS
      </h1>
      <p>
        Selamat datang di <strong>Perpustakaan Digital Sekolah</strong> — portal literasi modern bagi 
        <em>siswa</em>, <em>guru</em>, dan <em>admin</em> untuk menjelajahi dunia pengetahuan tanpa batas. 
        Temukan, baca, dan kelola koleksi e-book digital kapan saja, di mana saja.
      </p>
    </div>

    <!-- Login Cards -->
    <div class="row text-center justify-content-center mt-3 g-3">
      <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card menu-card p-3 shadow-sm rounded-4 h-100">
          <div class="icon-circle mx-auto bg-primary-subtle">
            <i class="fas fa-user-graduate fa-lg"></i>
          </div>
          <h6 class="mt-2 mb-1 fw-semibold text-primary">Login Siswa</h6>
          <p class="text-muted small">Akses koleksi e-book sesuai jurusan & kelas.</p>
          <a href="login_siswa.php" class="btn btn-sm btn-primary rounded-pill px-3">Masuk</a>
        </div>
      </div>

      <div class="col-sm-6 col-md-3 col-lg-3">
        <div class="card menu-card p-3 shadow-sm rounded-4 h-100">
          <div class="icon-circle mx-auto bg-success-subtle">
            <i class="fas fa-chalkboard-teacher fa-lg"></i>
          </div>
          <h6 class="mt-2 mb-1 fw-semibold text-success">Login Guru</h6>
          <p class="text-muted small">Kelola materi & akses referensi guru.</p>
          <a href="login_guru.php" class="btn btn-sm btn-success rounded-pill px-3">Masuk</a>
        </div>
      </div>

      <div class="col-sm-6 col-md-3 col-lg-3">
        <div class="card menu-card p-3 shadow-sm rounded-4 h-100">
          <div class="icon-circle mx-auto bg-danger-subtle">
            <i class="fas fa-user-cog fa-lg"></i>
          </div>
          <h6 class="mt-2 mb-1 fw-semibold text-danger">Login Admin</h6>
          <p class="text-muted small">Kelola koleksi & manajemen pengguna.</p>
          <a href="login_admin.php" class="btn btn-sm btn-danger rounded-pill px-3">Masuk</a>
        </div>
      </div>
    </div>

   <!-- Button Koleksi -->
<div class="text-center mt-3">
  <a href="koleksi.php" class="btn btn-outline-dark btn-sm rounded-pill px-4 fs-6">
    <i class="fas fa-book-open"></i> Jelajahi Koleksi E-Book
  </a>
</div>


  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
