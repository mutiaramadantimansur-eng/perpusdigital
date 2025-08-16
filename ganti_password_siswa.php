<?php
session_start();
include 'db/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: login_siswa.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    $query = $conn->query("SELECT password FROM users WHERE id = $user_id AND role = 'siswa' LIMIT 1");
    $user = $query->fetch_assoc();

    if (!$user || !password_verify($password_lama, $user['password'])) {
        $pesan = "<div class='alert alert-danger'><i class='bi bi-x-circle-fill me-2'></i>Password lama salah.</div>";
    } elseif ($password_baru !== $konfirmasi_password) {
        $pesan = "<div class='alert alert-warning'><i class='bi bi-exclamation-triangle-fill me-2'></i>Password baru dan konfirmasi tidak cocok.</div>";
    } else {
        $hashBaru = password_hash($password_baru, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password = '$hashBaru' WHERE id = $user_id");
        $pesan = "<div class='alert alert-success'><i class='bi bi-check-circle-fill me-2'></i>Password berhasil diperbarui.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ganti Password - PUSDIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1e3c72;
            --primary-light: #2a5298;
            --background: #f0f4ff;
        }

        body {
            background-color: var(--background);
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border-radius: 15px;
        }

        .card-header {
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            color: white;
            font-weight: 500;
        }

        .btn-primary {
            background-color: var(--primary);
            border: none;
        }

        .btn-primary:hover {
            background-color: var(--primary-light);
        }

        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-shield-lock me-2"></i>Ganti Password</span>
            <a href="profil_siswa.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
        <div class="card-body">
            <?= $pesan ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Password Lama</label>
                    <input type="password" name="password_lama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password_baru" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="konfirmasi_password" class="form-control" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Password Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
