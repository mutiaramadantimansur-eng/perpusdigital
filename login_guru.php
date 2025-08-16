<?php
session_start();
include 'db/koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role = 'guru'");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: guru_dashboard.php');
            exit();
        } else {
            $error = "Username atau password salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Guru - PUSDIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #e8f5e9;
            color: #333;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            gap: 3rem;
            background: #e8f5e9;
        }

        .left-side {
            flex: 1;
            max-width: 400px; 
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #2e7d32;
            padding: 1rem;
        }

        .left-side h1 {
            font-weight: 700;
            font-size: 2.4rem;
            margin-bottom: 0.5rem;
        }

        .left-side p {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            color: #4caf50;
        }

        .left-side img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(46, 125, 50, 0.15);
        }

        .right-side {
            flex: 1;
            max-width: 420px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 3rem 2.5rem;
        }

        .right-side h4 {
            margin-bottom: 1.8rem;
            font-weight: 700;
            color: #2e7d32;
            text-align: center;
        }

        .form-control {
            height: 50px;
            font-size: 1rem;
            border-radius: 8px;
        }

        .btn-success {
            height: 50px;
            font-size: 1.1rem;
            border-radius: 8px;
            font-weight: 600;
            background: #2e7d32;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-success:hover {
            background: #388e3c;
        }

        .text-center a {
            color: #2e7d32;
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
        <!-- Kolom Kiri -->
        <div class="left-side">
            <h1>Pusdis</h1>
            <p>Membangun Budaya Baca di Era Digital</p>
            <img src="img/guru.png" alt="Ilustrasi Guru" />
        </div>

        <!-- Kolom Kanan -->
        <div class="right-side">
            <h4>Masuk Akun Guru</h4>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" novalidate>
                <div class="mb-4">
                    <label for="username" class="form-label">Username </label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        required
                        autofocus
                        value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                    >
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-success w-100">Masuk</button>
            </form>
            <p class="mt-3 text-center">
            <a href="lupa_password_guru.php">🔐 Lupa Password?</a>
            </p>


            <div class="text-center mt-4">
                Belum punya akun? <a href="register.php?role=guru">Registrasi Guru</a><br>
                <a href="index.php" class="d-block mt-2">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>
