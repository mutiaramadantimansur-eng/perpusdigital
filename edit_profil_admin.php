<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_admin.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "eperpus");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$admin_id = $_SESSION['user_id'] ?? 0;
$admin = $conn->query("SELECT * FROM users WHERE id = $admin_id")->fetch_assoc();
$nama_lengkap = $admin['nama_lengkap'];
$foto_profil = $admin['foto_profil'];

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_baru = $conn->real_escape_string($_POST['nama_lengkap']);
    $foto_nama = $foto_profil;

    if (!empty($_FILES['foto_profil']['name'])) {
        $ext = pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION);
        $foto_nama = "admin_" . time() . "." . $ext;
        $target_path = "uploads/" . $foto_nama;

        if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $target_path)) {
            if (!empty($foto_profil) && file_exists("uploads/" . $foto_profil)) {
                unlink("uploads/" . $foto_profil);
            }
        } else {
            $error = "Gagal mengunggah foto profil.";
        }
    }

    if (empty($error)) {
        $update = $conn->query("UPDATE users SET nama_lengkap = '$nama_baru', foto_profil = '$foto_nama' WHERE id = $admin_id");
        if ($update) {
            $success = "Profil berhasil diperbarui.";
            $foto_profil = $foto_nama;
            $nama_lengkap = $nama_baru;
        } else {
            $error = "Gagal memperbarui profil.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            background-color: #ffffff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.07);
        }

        .form-label {
            font-weight: 500;
        }

        .btn-primary {
            background-color: #7f8c8d;
            border-color: #7f8c8d;
        }

        .btn-primary:hover {
            background-color: #707b7c;
        }

        .btn-secondary {
            background-color: #dfe6e9;
            color: #2d3436;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #b2bec3;
        }

        .img-preview {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #ccc;
            background-color: #f8f9fa;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
            color: #2d3436;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="card p-4 mx-auto" style="max-width: 600px;">
            <h3 class="title text-center mb-4">Edit Profil Admin</h3>

            <?php if ($success): ?>
                <div class="alert alert-success text-center"><?= $success ?></div>
            <?php elseif ($error): ?>
                <div class="alert alert-danger text-center"><?= $error ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <div class="mb-4 text-center">
                    <img src="uploads/<?= htmlspecialchars($foto_profil ?: 'default.png') ?>" class="img-preview" alt="Foto Profil">
                </div>

                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" value="<?= htmlspecialchars($nama_lengkap) ?>" required>
                </div>

                <div class="mb-4">
                    <label for="foto_profil" class="form-label">Foto Profil (opsional)</label>
                    <input type="file" name="foto_profil" id="foto_profil" class="form-control" accept="image/*">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="admin_dashboard.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
