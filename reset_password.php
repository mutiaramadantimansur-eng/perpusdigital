<?php
session_start();
include 'db/koneksi.php';

$error = '';
$success = '';
$token = $_GET['token'] ?? '';

if (!$token) {
    die('Token tidak ditemukan.');
}

// Cek token valid dan belum expired
$stmt = $conn->prepare("SELECT user_id, expires_at FROM password_resets WHERE token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die('Token tidak valid atau sudah kadaluarsa.');
}

$data = $result->fetch_assoc();
if (strtotime($data['expires_at']) < time()) {
    die('Token sudah kadaluarsa.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($password !== $password_confirm) {
        $error = "Password dan konfirmasi tidak sama.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt2 = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt2->bind_param("si", $password_hash, $data['user_id']);
        if ($stmt2->execute()) {
            // Hapus token setelah berhasil reset
            $conn->query("DELETE FROM password_resets WHERE token = '$token'");
            $success = "Password berhasil diubah. Silakan <a href='login_siswa.php'>login</a>.";
        } else {
            $error = "Gagal mengubah password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Reset Password - Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4ff;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }
        .reset-container {
            max-width: 400px;
            background: #fff;
            padding: 2.5rem 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 100%;
        }
        h3 {
            color: #0d47a1;
            margin-bottom: 1.8rem;
            text-align: center;
            font-weight: 700;
        }
        .form-control {
            height: 50px;
            font-size: 1rem;
            border-radius: 8px;
        }
        .btn-primary {
            height: 50px;
            font-size: 1.1rem;
            border-radius: 8px;
            font-weight: 600;
            background: #0d47a1;
            border: none;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background: #1565c0;
        }
        .alert {
            border-radius: 8px;
        }
        a {
            color: #0d47a1;
            font-weight: 600;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="reset-container">
    <h3>Reset Password</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="post" novalidate>
        <div class="mb-4">
            <label for="password" class="form-label">Password Baru</label>
            <input type="password" id="password" name="password" required class="form-control" placeholder="Minimal 6 karakter" autofocus>
        </div>
        <div class="mb-4">
            <label for="password_confirm" class="form-label">Konfirmasi Password</label>
            <input type="password" id="password_confirm" name="password_confirm" required class="form-control" />
        </div>
        <button type="submit" class="btn btn-primary w-100">Ubah Password</button>
    </form>
    <?php endif; ?>
</div>
</body>
</html>
