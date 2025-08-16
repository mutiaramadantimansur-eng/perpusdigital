<?php
session_start();
$conn = new mysqli("localhost", "root", "", "eperpus");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: login_guru.php");
    exit;
}

$guru_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role = 'guru'");
$stmt->bind_param("i", $guru_id);
$stmt->execute();
$result = $stmt->get_result();
$guru = $result->fetch_assoc();

if (!$guru) {
    echo "❌ Profil guru tidak ditemukan.";
    exit;
}

// Cek path foto
$foto_path = !empty($guru['foto']) && file_exists("uploads/foto_profil/" . $guru['foto'])
    ? "uploads/foto_profil/" . $guru['foto']
    : "assets/img/default_guru.png"; // fallback jika tidak ada foto
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Guru - PUSDIS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #e8f5e9;
        }

        .top-banner {
            background-color: #43a047;
            color: white;
            padding: 25px 20px;
            text-align: center;
            border-radius: 0 0 20px 20px;
        }

        .top-banner h1 {
            font-weight: 700;
            font-size: 1.6rem;
        }

        .content-area {
            max-width: 700px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            border-left: 5px solid #43a047;
            border-radius: 12px;
        }

        .card-header {
            background-color: #43a047;
            color: white;
            border-radius: 12px 12px 0 0;
            font-weight: 600;
        }

        .foto-profil {
            display: block;
            margin: 0 auto 20px;
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #43a047;
            background-color: #fff;
        }

        .btn-kembali, .btn-edit, .btn-password {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .btn-password {
            margin-left: 10px;
        }

        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #777;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="top-banner">
    <h1>👨‍🏫 Profil Guru</h1>
    <p>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
</div>

<div class="content-area">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-person-circle me-2"></i>Informasi Akun</span>
            <a href="guru_dashboard.php" class="btn btn-light btn-sm btn-kembali">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <img src="<?= $foto_path ?>" alt="Foto Profil Guru" class="foto-profil">
            <p><strong>Nama Lengkap:</strong> <?= htmlspecialchars($guru['nama_lengkap']) ?></p>
            <p><strong>Username:</strong> <?= htmlspecialchars($guru['username']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($guru['email']) ?></p>
            <p><strong>Dibuat pada:</strong> <?= htmlspecialchars($guru['created_at']) ?></p>

            <div class="mt-3">
                <a href="edit_profil_guru.php?id=<?= $guru_id ?>" class="btn btn-warning btn-edit">
                    <i class="bi bi-pencil-square"></i> Edit Profil
                </a>
                <a href="ganti_password_guru.php" class="btn btn-outline-danger btn-sm btn-password">
                    <i class="bi bi-shield-lock"></i> Ganti Password
                </a>
            </div>
        </div>
    </div>
</div>

<div class="footer">
    &copy; <?= date('Y') ?> PUSDIS - Perpustakaan Digital Sekolah
</div>

</body>
</html>
