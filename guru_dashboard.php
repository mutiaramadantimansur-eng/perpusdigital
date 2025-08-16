<?php
session_start();
$conn = new mysqli("localhost", "root", "", "eperpus");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: login_guru.php");
    exit;
}

$guru_id = $_SESSION['user_id'];
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$stmt = $conn->prepare("SELECT nama_lengkap, foto FROM users WHERE id = ?");
$stmt->bind_param("i", $guru_id);
$stmt->execute();
$result = $stmt->get_result();
$guru = $result->fetch_assoc();

$foto_profil = (!empty($guru['foto']) && file_exists("uploads/foto_profil/" . $guru['foto']))
    ? "uploads/foto_profil/" . $guru['foto']
    : "";
    
$query = "SELECT ebooks.*, jurusan.nama_jurusan 
          FROM ebooks 
          LEFT JOIN jurusan ON ebooks.jurusan_id = jurusan.id 
          WHERE ebooks.untuk_guru = 1";

if (!empty($search)) {
    $query .= " AND (
        ebooks.judul LIKE '%$search%' OR 
        ebooks.kategori LIKE '%$search%' OR 
        CAST(ebooks.kelas_id AS CHAR) LIKE '%$search%' OR 
        jurusan.nama_jurusan LIKE '%$search%'
    )";
}
$query .= " ORDER BY ebooks.id DESC";
$ebooks = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Guru</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f4f3;
            margin: 0;
            padding: 0;
        }
        .header {
            background: linear-gradient(135deg, #388e3c, #66bb6a);
            color: white;
            padding: 30px 20px 60px;
            border-radius: 0 0 25px 25px;
            position: relative;
            text-align: center;
        }
        .header h2 {
            font-size: 1.7rem;
            font-weight: 700;
        }
        .icon-logout {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            font-size: 1.6rem;
        }
        .icon-profil {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .icon-profil img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }
        .container {
            max-width: 1080px;
            margin: -40px auto 20px;
            padding: 0 20px;
        }
        .search-bar {
            margin-bottom: 25px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }
        .card-ebook {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.07);
            padding: 16px;
            transition: 0.2s;
            border-left: 4px solid #388e3c;
        }
        .card-ebook:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.1);
        }
        .card-title {
            font-size: 1rem;
            font-weight: bold;
            color: #2e7d32;
            margin-bottom: 6px;
        }
        .card-info {
            font-size: 0.85rem;
            color: #555;
            margin-bottom: 4px;
        }
        .btn-download {
            font-size: 0.8rem;
            padding: 6px 12px;
        }
        .footer {
            text-align: center;
            color: #999;
            padding: 20px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<!-- Header dan Ikon -->
<div class="header">
    <a href="logout.php" class="icon-logout" title="Keluar"><i class="bi bi-box-arrow-left"></i></a>
    <div class="icon-profil">
        <a href="profil_guru.php">
            <?php if (!empty($foto_profil)): ?>
                <img src="<?= htmlspecialchars($foto_profil) ?>" alt="Profil">
            <?php else: ?>
                <i class="bi bi-person-circle fs-4 text-white"></i>
            <?php endif; ?>
        </a>
    </div>
    <h2>Selamat Datang, <?= htmlspecialchars($guru['nama_lengkap']) ?> 👨‍🏫</h2>
    <p class="mb-0">E-Perpustakaan Digital Interaktif untuk Guru</p>
</div>

<!-- Konten -->
<div class="container">
    <form method="get" class="search-bar">
        <div class="input-group">
            <input type="text" class="form-control" name="search" placeholder="Cari judul, kelas, jurusan, kategori..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-success" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>

    <h5 class="mb-3">📘 Koleksi E-Book Guru</h5>

    <?php if ($ebooks && $ebooks->num_rows > 0): ?>
        <div class="grid">
            <?php while ($ebook = $ebooks->fetch_assoc()): ?>
                <div class="card-ebook">
                    <div class="card-title"><?= htmlspecialchars($ebook['judul']) ?></div>
                    <div class="card-info"><i class="bi bi-person-fill me-1"></i> <?= htmlspecialchars($ebook['penulis']) ?></div>
                    <div class="card-info"><i class="bi bi-tag-fill me-1"></i> <?= htmlspecialchars($ebook['kategori']) ?></div>
                    <div class="card-info"><i class="bi bi-bookmark-check-fill me-1"></i> 
                        <?= $ebook['kelas_id'] ? 'Kelas ' . $ebook['kelas_id'] : '-' ?>
                        <?= $ebook['nama_jurusan'] ? ' - ' . $ebook['nama_jurusan'] : '' ?>
                    </div>
                    <a href="<?= htmlspecialchars($ebook['file_path']) ?>" target="_blank" class="btn btn-sm btn-success btn-download mt-2"><i class="bi bi-download me-1"></i> Unduh</a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="text-center text-muted mt-4">📂 Tidak ada e-book ditemukan berdasarkan pencarian Anda.</p>
    <?php endif; ?>
</div>

<!-- Footer -->
<div class="footer">
    &copy; <?= date('Y') ?> PUSDIS - Perpustakaan Digital Sekolah
</div>

</body>
</html>
