<?php
session_start();
$conn = new mysqli("localhost", "root", "", "eperpus");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header("Location: login_guru.php");
    exit;
}

$guru_id = $_SESSION['user_id'];
$pesan = "";

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role = 'guru'");
$stmt->bind_param("i", $guru_id);
$stmt->execute();
$result = $stmt->get_result();
$guru = $result->fetch_assoc();

if (!$guru) {
    echo "❌ Data guru tidak ditemukan.";
    exit;
}

// Proses jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $email = $_POST['email'];

    // Upload foto jika ada
    $foto = $guru['foto'];
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $namaFile = "guru_" . $guru_id . "_" . time() . "." . $ext;
        $uploadDir = "uploads/foto_profil/";
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $namaFile);
        $foto = $namaFile;
    }

    $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, username = ?, email = ?, foto = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nama_lengkap, $username, $email, $foto, $guru_id);

    if ($stmt->execute()) {
        $pesan = "✅ Profil berhasil diperbarui.";
        $guru['nama_lengkap'] = $nama_lengkap;
        $guru['username'] = $username;
        $guru['email'] = $email;
        $guru['foto'] = $foto;
        $_SESSION['username'] = $username;
    } else {
        $pesan = "❌ Gagal memperbarui profil.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Profil Guru</h5>
            <a href="profil_guru.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
        <div class="card-body">
            <?php if ($pesan): ?>
                <div class="alert alert-info"><?= htmlspecialchars($pesan) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($guru['nama_lengkap']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($guru['username']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($guru['email']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto Profil</label><br>
                    <?php if (!empty($guru['foto']) && file_exists("uploads/foto_profil/" . $guru['foto'])): ?>
                        <img src="uploads/foto_profil/<?= $guru['foto'] ?>" alt="Foto Profil" width="80" class="mb-2 rounded-circle"><br>
                    <?php endif; ?>
                    <input type="file" name="foto" class="form-control">
                </div>
                <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Simpan</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
