<?php
session_start();
$conn = new mysqli("localhost", "root", "", "eperpus");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: login_guru.php");
    exit;
}

$guru_id = $_SESSION['user_id'];
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ? AND role = 'guru'");
    $stmt->bind_param("i", $guru_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        $pesan = "❌ Data pengguna tidak ditemukan.";
    } elseif (!password_verify($password_lama, $user['password'])) {
        $pesan = "❌ Password lama salah.";
    } elseif ($password_baru !== $konfirmasi_password) {
        $pesan = "❌ Konfirmasi password tidak cocok.";
    } else {
        $password_baru_hash = password_hash($password_baru, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update->bind_param("si", $password_baru_hash, $guru_id);
        if ($update->execute()) {
            $pesan = "✅ Password berhasil diperbarui.";
        } else {
            $pesan = "❌ Gagal mengubah password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ganti Password Guru - PUSDIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #e8f5e9;
        }

        .container {
            max-width: 700px;
            margin-top: 50px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .card-header {
            background-color: #ffb300;
            color: #212121;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .btn-primary {
            background-color: #43a047;
            border: none;
        }

        .btn-primary:hover {
            background-color: #388e3c;
        }

        .btn-secondary {
            background-color: #c8e6c9;
            color: #2e7d32;
        }

        .alert-info {
            background-color: #e1f5fe;
            color: #0277bd;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-shield-lock me-2"></i>Ganti Password Guru</span>
            <a href="profil_guru.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
        <div class="card-body">
            <?php if ($pesan): ?>
                <div class="alert alert-info"><?= htmlspecialchars($pesan) ?></div>
            <?php endif; ?>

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

                <button type="submit" class="btn btn-primary mt-2">
                    <i class="bi bi-key me-1"></i> Simpan Password Baru
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
