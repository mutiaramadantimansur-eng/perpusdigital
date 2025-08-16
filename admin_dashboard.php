<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login_admin.php');
    exit();
}

$conn = new mysqli("localhost", "root", "", "eperpus");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$admin_id = $_SESSION['user_id'] ?? 0;
$admin_result = $conn->query("SELECT nama_lengkap, foto_profil FROM users WHERE id = $admin_id AND role = 'admin'");
$admin_data = $admin_result && $admin_result->num_rows > 0 ? $admin_result->fetch_assoc() : ['nama_lengkap' => 'Admin', 'foto_profil' => 'default.png'];

$nama_admin = $admin_data['nama_lengkap'];
$foto_admin = !empty($admin_data['foto_profil']) ? $admin_data['foto_profil'] : 'default.png';

// Ambil input pencarian dan filter
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$kategori = isset($_GET['kategori']) ? $conn->real_escape_string($_GET['kategori']) : '';

$where = [];
if (!empty($search)) {
    $where[] = "(judul LIKE '%$search%' OR penulis LIKE '%$search%')";
}
if (!empty($kategori)) {
    $where[] = "kategori = '$kategori'";
}
$where_clause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$ebooks = $conn->query("SELECT * FROM ebooks $where_clause ORDER BY tanggal_upload DESC");
$kategori_result = $conn->query("SELECT DISTINCT kategori FROM ebooks ORDER BY kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
       body {
    background: linear-gradient(to right, #e0f7fa, #e8f5e9); /* latar belakang halus biru-hijau */
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
}

.header {
    background: linear-gradient(90deg, #00bcd4, #4caf50); /* gradien biru ke hijau */
    color: #fff;
    padding: 1.5rem 2rem;
    border-radius: 0 0 12px 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.btn-biru, .btn-abu {
    background: linear-gradient(to right, #26c6da, #66bb6a); /* tombol gradasi */
    border: none;
    color: #fff;
    font-weight: 500;
}
.btn-biru:hover, .btn-abu:hover {
    background: linear-gradient(to right, #00acc1, #43a047); /* hover tombol */
    color: #fff;
}

.btn-logout, .btn-profil {
    background-color: transparent;
    border: none;
    padding: 0.4rem 0.6rem;
    color: #fff;
}

.btn-logout:hover, .btn-profil:hover {
    background-color: rgba(255, 255, 255, 0.2);
    border-radius: 8px;
}

.card {
    border-radius: 12px;
    background-color: #ffffff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.table th, .table td {
    vertical-align: middle;
    padding: 0.75rem;
    font-size: 0.95rem;
}

.foto-profil {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
    margin-right: 10px;
}
    
                
    </style>
</head>
<body>

    <div class="header mb-4">
        <div class="container d-flex justify-content-between align-items-center flex-wrap">
            <div class="d-flex align-items-center">
                <img src="uploads/<?= htmlspecialchars($foto_admin) ?>" alt="Foto Profil" class="foto-profil">
                <div>
                    <h1 class="h5 mb-0"><?= htmlspecialchars($nama_admin) ?></h1>
                    <p class="mb-0">Hallo Admin PUSDIS</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="profil_admin.php" class="btn btn-profil" title="Profil Admin">
                    <i class="bi bi-person-circle fs-5"></i>
                </a>
                <a href="logout.php" class="btn btn-logout" title="Logout">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="mb-4 d-flex flex-wrap gap-2">
            <a href="kelola_ebook.php" class="btn btn-abu">Upload E-Book</a>
            <a href="statistik_penggunaan.php" class="btn btn-abu">Statistik Penggunaan Siswa</a>
        </div>

        <div class="card p-4 mb-4">
    <form class="row g-3 align-items-end" method="get" action="">
        <div class="col-md-6">
            <label class="form-label">Pencarian Judul / Penulis</label>
            <input type="text" name="search" class="form-control" placeholder="Contoh: Matematika Dasar" value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Filter Kategori</label>
            <select name="kategori" class="form-select">
                <option value="">-- Semua Kategori --</option>
                <?php while ($k = $kategori_result->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($k['kategori']) ?>" <?= $kategori == $k['kategori'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['kategori']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-abu">
                <i class="bi bi-search"></i> Cari
            </button>
        </div>
    </form>
</div>


<div class="card p-4">
    <h4 class="mb-4 fw-semibold text-success-emphasis">📚 Daftar E-Book Terupload</h4>

    <div class="table-responsive">
        <table class="table table-hover table-bordered text-center align-middle">
            <thead class="table-light">
                <tr class="align-middle">
                    <th style="width: 50px;">No</th>
                    <th class="text-start">Judul</th>
                    <th class="text-start">Penulis</th>
                    <th>Kategori</th>
                    <th>File</th>
                    <th>Tanggal Upload</th>
                    <th style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($ebooks && $ebooks->num_rows > 0): ?>
                    <?php $no = 1; while ($row = $ebooks->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="text-start"><?= htmlspecialchars($row['judul']) ?></td>
                            <td class="text-start"><?= htmlspecialchars($row['penulis']) ?></td>
                            <td><?= htmlspecialchars($row['kategori']) ?></td>
                            <td>
                                <a href="<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Lihat E-Book">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                            <td><?= date('d M Y', strtotime($row['tanggal_upload'])) ?></td>
                            <td>
                                <a href="edit_ebook.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="hapus_ebook.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus e-book ini?')">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-muted">Tidak ada e-book ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


</body>
</html>
