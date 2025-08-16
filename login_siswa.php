<?php
session_start();
include 'db/koneksi.php';

$error = ''; // ✅ Inisialisasi variabel error

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Username dan password wajib diisi.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role = 'siswa'");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['role'] = 'siswa';
                header("Location: siswa_dashboard.php");
                exit();
            } else {
                $error = "Password salah.";
            }
        } else {
            $error = "Pengguna tidak ditemukan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Login Siswa - Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4ff;
            color: #333;
        }
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            gap: 3rem;
            background: #f0f4ff;
        }
        .left-side {
            flex: 1;
            max-width: 450px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #0d47a1;
        }
        .left-side h1 {
            font-weight: 700;
            font-size: 2.8rem;
            margin-bottom: 0.3rem;
        }
        .left-side p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            color: #3b82f6;
        }
        .left-side img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(13, 71, 161, 0.2);
        }
        .right-side {
            flex: 1;
            max-width: 420px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 3rem 2.5rem;
        }
        .right-side h4 {
            margin-bottom: 1.8rem;
            font-weight: 700;
            color: #0d47a1;
            text-align: center;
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
        .text-center a {
            color: #0d47a1;
            text-decoration: none;
            font-weight: 600;
        }
        .text-center a:hover {
            text-decoration: underline;
        }
        .alert {
            border-radius: 8px;
        }
        @media (max-width: 900px) {
            .login-wrapper {
                flex-direction: column;
                padding: 1rem;
                gap: 2rem;
            }
            .left-side, .right-side {
                max-width: 100%;
                flex: none;
            }
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="left-side">
        <h1>Pusdis</h1>
        <p>Baca, Belajar, dan Berkembang Bersama PUSDIS</p>
        <img src="img/ilustrasi_buku.png" alt="Ilustrasi Buku" />
    </div>
    <div class="right-side">
        <h4>Masuk Akun Siswa</h4>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
            <div class="mb-4">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Masuk</button>
        </form>
        <p class="mt-3 text-center">
            <a href="lupa_password_siswa.php">🔐 Lupa Password?</a>
        </p>
        <div class="text-center mt-4">
            Belum punya akun? <a href="register.php?role=siswa">Registrasi Siswa</a><br>
            <a href="index.php" class="d-block mt-2">Kembali ke Beranda</a>
        </div>
    </div>
</div>
</body>
</html>
