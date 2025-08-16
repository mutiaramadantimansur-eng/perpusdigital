<?php
session_start();
include 'db/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: login_siswa.php');
    exit();
}

$username = $_SESSION['username'] ?? 'Siswa';
$user_id = $_SESSION['user_id'];

$kelasFilter = $_GET['kelas'] ?? '';
$jurusanFilter = $_GET['jurusan'] ?? '';
$judulFilter = $_GET['judul'] ?? '';

// Ambil data jurusan
$daftarJurusan = [];
$jurusanQuery = $conn->query("SELECT id, nama_jurusan FROM jurusan");
if ($jurusanQuery) {
    while ($row = $jurusanQuery->fetch_assoc()) {
        $daftarJurusan[] = $row;
    }
}

// Ambil foto profil dari tabel users
$foto_profil = 'assets/default-profile.png';

$queryFoto = "SELECT foto_profil FROM users WHERE id = $user_id LIMIT 1";
$resultFoto = $conn->query($queryFoto);

if ($resultFoto) {
    $row = $resultFoto->fetch_assoc();
    if ($row && !empty($row['foto_profil'])) {
        $fotoPath = 'uploads/profil/' . $row['foto_profil'];
        if (file_exists($fotoPath)) {
            $foto_profil = $fotoPath;
        }
    }
}


// Query e-book
$sql = "SELECT ebooks.*, jurusan.nama_jurusan FROM ebooks 
        LEFT JOIN jurusan ON ebooks.jurusan_id = jurusan.id 
        WHERE untuk_guru = 0";

if ($kelasFilter !== '') {
    $sql .= " AND ebooks.kelas_id = " . intval($kelasFilter);
}

if ($jurusanFilter !== '') {
    $sql .= " AND ebooks.jurusan_id = " . intval($jurusanFilter);
}

if ($judulFilter !== '') {
    $judulFilterEscaped = $conn->real_escape_string($judulFilter);
    $sql .= " AND ebooks.judul LIKE '%$judulFilterEscaped%'";
}

$sql .= " ORDER BY ebooks.id DESC";
$result = $conn->query($sql);
if (!$result) {
    die("Query gagal: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa - PUSDIS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(90deg, #1e3c72, #2a5298);
            --primary-color: #1e3c72;
            --primary-color-dark: #16325c;
            --text-dark: #2c3e50;
            --text-muted: #7f8c8d;
            --card-bg: #ffffff;
            --body-bg: #f4f8ff;
            --font-family: 'Poppins', sans-serif;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--body-bg);
            color: var(--text-dark);
            font-size: 15px;
        }

        .top-banner {
            background: var(--primary-gradient);
            color: white;
            padding: 40px 20px 20px 20px;
            text-align: center;
            border-radius: 0 0 30px 30px;
            position: relative;
        }

        .top-banner h1 {
            font-weight: 700;
            font-size: 2.3rem;
        }

        .top-banner p {
            font-size: 1.05rem;
            margin-top: 6px;
        }

        .profile-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .profile-icon img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }

        .content-area {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }

        .ebook-card {
            background-color: var(--card-bg);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.06);
            transition: 0.3s ease;
            border-left: 5px solid var(--primary-color);
        }

        .ebook-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(30, 60, 114, 0.15);
        }

        .ebook-title {
            font-size: 1.15rem;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .ebook-info {
            color: var(--text-muted);
            font-size: 0.92rem;
        }

        .btn-read {
            background-color: var(--primary-color);
            color: white;
            border-radius: 8px;
            margin-top: 12px;
            padding: 6px 12px;
            font-size: 0.9rem;
        }

        .btn-read:hover {
            background-color: var(--primary-color-dark);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 24px;
        }

        .footer {
            text-align: center;
            padding: 30px 10px;
            color: #888;
            font-size: 0.9rem;
            margin-top: 40px;
        }

        .filter-form {
            background-color: #f0f6ff;
            border-left: 5px solid var(--primary-color);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: var(--primary-color-dark);
            border-color: var(--primary-color-dark);
        }

        label.form-label {
            font-weight: 500;
            font-size: 0.93rem;
            color: var(--text-dark);
        }
    </style>
</head>
<body>

<div class="top-banner">
    <h1>Halo, <?= htmlspecialchars($username) ?>! 👋</h1>
    <p>Selamat datang di <strong>PUSDIS</strong> – Perpustakaan Digital Sekolah. Jelajahi e-book edukatif dan tingkatkan wawasanmu 📚</p>
    <a href="profil_siswa.php" class="profile-icon" title="Lihat Profil">
        <img src="<?= $foto_profil ?>" alt="Foto Profil">
    </a>
</div>

<div class="content-area">
    <div class="d-flex justify-content-start mb-2">
        <a href="logout.php" class="btn btn-outline-danger"><i class="bi bi-box-arrow-left me-1"></i> Logout</a>
    </div>

    <!-- Filter -->
    <form method="get" class="filter-form shadow-sm">
        <div class="row g-3">
            <div class="col-md-3">
                <label for="kelas" class="form-label">Filter Kelas</label>
                <select name="kelas" id="kelas" class="form-select">
                    <option value="">Semua</option>
                    <option value="10" <?= $kelasFilter === '10' ? 'selected' : '' ?>>Kelas 10</option>
                    <option value="11" <?= $kelasFilter === '11' ? 'selected' : '' ?>>Kelas 11</option>
                    <option value="12" <?= $kelasFilter === '12' ? 'selected' : '' ?>>Kelas 12</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="jurusan" class="form-label">Filter Jurusan</label>
                <select name="jurusan" id="jurusan" class="form-select">
                    <option value="">Semua</option>
                    <?php foreach ($daftarJurusan as $j): ?>
                        <option value="<?= $j['id'] ?>" <?= $jurusanFilter == $j['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($j['nama_jurusan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="judul" class="form-label">Cari Judul</label>
                <input type="text" name="judul" id="judul" class="form-control" placeholder="Contoh: Matematika Dasar" value="<?= htmlspecialchars($judulFilter) ?>">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
            </div>
        </div>
    </form>

    <h4 class="mb-3">📘 Daftar E-Book Tersedia</h4>

    <?php if ($result->num_rows > 0): ?>
        <div class="grid">
            <?php while ($ebook = $result->fetch_assoc()): ?>
                <div class="ebook-card">
                    <div class="ebook-title"><?= htmlspecialchars($ebook['judul']) ?></div>
                    <div class="ebook-info">✍️ Penulis: <?= htmlspecialchars($ebook['penulis']) ?></div>
                    <div class="ebook-info">🏷️ Kategori: <?= htmlspecialchars($ebook['kategori']) ?></div>
                    <div class="ebook-info">🎓 Kelas <?= htmlspecialchars($ebook['kelas_id']) ?> - <?= htmlspecialchars($ebook['nama_jurusan']) ?></div>
                    <a href="baca_ebook.php?id=<?= $ebook['id'] ?>" class="btn btn-read btn-sm" target="_blank"><i class="bi bi-book"></i> Baca E-Book</a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="text-muted mt-4">😕 Tidak ada e-book yang ditemukan sesuai pencarian.</p>
    <?php endif; ?>
</div>

<div class="footer">
    &copy; <?= date('Y') ?> PUSDIS – Perpustakaan Digital Sekolah. Semua Hak Dilindungi.
</div>

</body>
</html>
