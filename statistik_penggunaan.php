<?php
session_start();
include 'db/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login_admin.php');
    exit();
}

$filter = $_GET['filter'] ?? 'semua';
$search = $_GET['search'] ?? '';

$sql = "SELECT s.*, u.username, u.role, e.judul 
        FROM statistik_penggunaan s 
        JOIN users u ON s.user_id = u.id 
        JOIN ebooks e ON s.ebook_id = e.id";

$where = [];

if ($filter === 'siswa') {
    $where[] = "u.role = 'siswa'";
} elseif ($filter === 'guru') {
    $where[] = "u.role = 'guru'";
}

if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $where[] = "u.username LIKE '%$search%'";
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY s.waktu_mulai DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Statistik Penggunaan E-Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #dbeafe, #d1fae5);
            min-height: 100vh;
        }
        .header-bar {
            background: linear-gradient(to right, #06b6d4, #10b981);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .table-wrapper {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.05);
            padding: 1.5rem;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="header-bar">
        📊 Statistik Penggunaan E-Book
    </div>

    <form method="get" class="row g-2 mb-3 align-items-center">
        <div class="col-auto">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari Username..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">
                <i class="bi bi-search"></i> Cari
            </button>
            <a href="statistik_penggunaan.php" class="btn btn-sm btn-secondary">
                <i class="bi bi-x-lg"></i> Reset
            </a>
        </div>
    </form>

    <div class="table-wrapper">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-success">
                <tr class="text-center">
                    <th>No</th>
                    <th>Username</th>
                    <th>Peran</th>
                    <th>Judul E-Book</th>
                    <th>Waktu Mulai</th>
                    <th>Waktu Selesai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td class="text-capitalize"><?= htmlspecialchars($row['role']) ?></td>
                            <td><?= htmlspecialchars($row['judul']) ?></td>
                            <td><?= $row['waktu_mulai'] ?></td>
                            <td><?= $row['waktu_selesai'] ?? '-' ?></td>
                            <td class="text-center">
                                <form action="hapus_statistik.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    <input type="hidden" name="statistik_id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data penggunaan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <a href="admin_dashboard.php" class="btn btn-sm btn-danger">
            ← Kembali
        </a>
    </div>
</div>
</body>
</html>
