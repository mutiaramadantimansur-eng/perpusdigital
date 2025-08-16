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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = $conn->real_escape_string($_POST['nama_lengkap']);
    $kelas = $conn->real_escape_string($_POST['kelas']);
    $jurusan = $conn->real_escape_string($_POST['jurusan']);

    if (!empty($_FILES['foto_profil']['name'])) {
        $foto = $_FILES['foto_profil']['name'];
        $tmp = $_FILES['foto_profil']['tmp_name'];
        $path = 'uploads/' . $foto;
        move_uploaded_file($tmp, $path);
        $conn->query("UPDATE users SET nama_lengkap = '$nama_lengkap', kelas = '$kelas', jurusan = '$jurusan', foto_profil = '$path' WHERE id = $user_id");
    } else {
        $conn->query("UPDATE users SET nama_lengkap = '$nama_lengkap', kelas = '$kelas', jurusan = '$jurusan' WHERE id = $user_id");
    }

    header('Location: profil_siswa.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil Siswa</title>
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
            font-weight: bold;
        }

        .form-label {
            font-weight: 500;
        }

        .btn-success {
            background-color: var(--primary);
            border: none;
        }

        .btn-success:hover {
            background-color: var(--primary-light);
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header d-flex align-items-center">
            <i class="bi bi-pencil-square me-2"></i> Edit Profil
        </div>
        <div class="card-body">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" value="<?= htmlspecialchars($siswa['nama_lengkap']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="kelas" class="form-label">Kelas</label>
                    <input type="text" name="kelas" id="kelas" class="form-control" value="<?= htmlspecialchars($siswa['kelas']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="jurusan" class="form-label">Jurusan</label>
                    <input type="text" name="jurusan" id="jurusan" class="form-control" value="<?= htmlspecialchars($siswa['jurusan']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="foto_profil" class="form-label">Foto Profil (Opsional)</label>
                    <input type="file" name="foto_profil" id="foto_profil" class="form-control">
                </div>
                <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                <a href="profil_siswa.php" class="btn btn-secondary ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
