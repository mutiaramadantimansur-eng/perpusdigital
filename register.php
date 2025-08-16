<?php
session_start();
include 'db/koneksi.php';

$roles_allowed = ['admin', 'guru', 'siswa'];
$role = $_GET['role'] ?? 'siswa'; // default siswa kalau gak ada

if (!in_array($role, $roles_allowed)) {
    die("Role tidak dikenali.");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validasi
    if ($username === '' || $password === '' || $password_confirm === '') {
        $error = "Semua field harus diisi.";
    } elseif ($password !== $password_confirm) {
        $error = "Password dan konfirmasi password tidak sama.";
    } else {
        // Cek username sudah ada atau belum
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username sudah digunakan, silakan pilih yang lain.";
        } else {
            // Hash password dan simpan
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $password_hash, $role);

            if ($stmt->execute()) {
                $success = "Registrasi berhasil! Silakan <a href='login.php?role=" . htmlspecialchars($role) . "'>login</a>.";
            } else {
                $error = "Terjadi kesalahan saat registrasi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Registrasi <?= htmlspecialchars($role) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="mx-auto p-4 bg-white rounded shadow" style="max-width: 400px;">
        <h3 class="mb-3 text-center">Registrasi <?= ucfirst($role) ?></h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" required class="form-control" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" />
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" required class="form-control" />
            </div>
            <div class="mb-3">
                <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirm" id="password_confirm" required class="form-control" />
            </div>

            <button type="submit" class="btn btn-success w-100">Daftar</button>
        </form>

        <div class="mt-3 text-center">
            Sudah punya akun? <a href="login.php?role=<?= htmlspecialchars($role) ?>">Login di sini</a>
        </div>

        <div class="mt-3 text-center">
            <a href="index.php">Kembali ke Beranda</a>
        </div>
    </div>
</div>
</body>
</html>
