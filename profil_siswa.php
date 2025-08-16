<?php
session_start();
include 'db/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: login_siswa.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$query = $conn->query("SELECT * FROM users WHERE id = $user_id AND role = 'siswa' LIMIT 1");

if ($query && $query->num_rows > 0) {
    $siswa = $query->fetch_assoc();
} else {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Data siswa tidak ditemukan.</div></div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Siswa - PUSDIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(90deg, #1e3c72, #2a5298);
            --primary-color: #1e3c72;
            --primary-color-dark: #16325c;
            --background: #f4f8ff;
        }

        body {
            background-color: var(--background);
            font-family: 'Segoe UI', sans-serif;
            color: #2c3e50;
        }

        .card {
            border-radius: 15px;
        }

        .card-header {
            background: var(--primary-gradient);
            color: white;
            font-weight: 600;
        }

        .btn-edit, .btn-password {
            font-size: 0.9rem;
            margin-right: 10px;
        }

        .btn-warning {
            background-color: #f39c12;
            border-color: #f39c12;
            color: white;
        }

        .btn-warning:hover {
            background-color: #e67e22;
            border-color: #e67e22;
        }

        .btn-outline-danger {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline-danger:hover {
            background-color: var(--primary-color-dark);
            color: white;
            border-color: var(--primary-color-dark);
        }

        .profile-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid var(--primary-color);
        }

        @media (max-width: 768px) {
            .profile-info {
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5><i class="bi bi-person-circle me-2"></i> Informasi Akun</h5>
            <a href="siswa_dashboard.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    <?php if (!empty($siswa['foto_profil']) && file_exists("uploads/profil/{$siswa['foto_profil']}")): ?>
                        <img src="uploads/profil/<?= htmlspecialchars($siswa['foto_profil']) ?>" alt="Foto Profil" class="profile-img">
                    <?php else: ?>
                        <img src="assets/default-profile.png" alt="Foto Default" class="profile-img">
                    <?php endif; ?>
                </div>
                <div class="col-md-9 profile-info">
                    <p><strong>Nama Lengkap:</strong> <?= htmlspecialchars($siswa['nama_lengkap']) ?></p>
                    <p><strong>Username:</strong> <?= htmlspecialchars($siswa['username']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($siswa['email']) ?></p>
                    <p><strong>Dibuat pada:</strong> <?= htmlspecialchars($siswa['created_at']) ?></p>
                    <p><strong>Kelas:</strong> <?= htmlspecialchars($siswa['kelas']) ?></p>
                    <p><strong>Jurusan:</strong> <?= htmlspecialchars($siswa['jurusan']) ?></p>

                    <a href="edit_profil_siswa.php" class="btn btn-warning btn-edit"><i class="bi bi-pencil-square"></i> Edit Profil</a>
                    <a href="ganti_password_siswa.php" class="btn btn-outline-danger btn-password"><i class="bi bi-shield-lock"></i> Ganti Password</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
