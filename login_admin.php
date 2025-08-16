<?php
session_start();
include 'db/koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = 'admin';

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role = ?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: admin_dashboard.php');
        exit();
    } else {
        $error = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            background: linear-gradient(to right, #dbeafe, #d1fae5); /* Gradien biru ke hijau */
        }

        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem;
            gap: 2rem;
        }

        .left-side {
            flex: 1;
            max-width: 450px;
            color: #1e3a8a;
        }

        .left-side h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #0f766e;
        }

        .left-side p {
            font-size: 1.2rem;
            color: #334155;
        }

        .left-side img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .right-side {
            flex: 1;
            max-width: 400px;
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }

        .right-side h4 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: #0f766e;
            background: linear-gradient(to right, #06b6d4, #10b981);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            -webkit-text-fill-color: transparent;
        }


        .form-control {
            height: 45px;
            border-radius: 6px;
        }

        .btn-login {
            background: linear-gradient(to right, #06b6d4, #10b981);
            border: none;
            height: 45px;
            font-weight: 600;
            border-radius: 6px;
            color: white;
            transition: 0.3s ease;
        }

        .btn-login:hover {
            opacity: 0.9;
        }

        .text-center a {
            color: #0f766e;
            text-decoration: none;
            font-weight: 500;
        }

        .text-center a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 6px;
        }

        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
                gap: 1.5rem;
            }

            .left-side, .right-side {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <!-- Kolom Kiri -->
        <div class="left-side">
            <h1>PUSDIS</h1>
            <p>Portal Administratif untuk Pengelola Perpustakaan Digital</p>
            <img src="img/admin.png" alt="Ilustrasi Admin" />
        </div>

        <!-- Kolom Kanan -->
        <div class="right-side">
            <h4>Masuk Akun Admin</h4>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" novalidate>
                <div class="mb-4">
                    <label for="username" class="form-label">Username</label>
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

                <button type="submit" class="btn btn-login w-100">Login</button>
            </form>

            <div class="text-center mt-4">
                <a href="index.php">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>
