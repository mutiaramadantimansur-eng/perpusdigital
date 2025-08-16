<?php
$conn = new mysqli("localhost", "root", "", "eperpus");
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password_baru = $_POST['password'];

    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND email = ? AND role = 'guru'");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
        $update->bind_param("ss", $hashed_password, $username);
        $update->execute();

        $message = "✅ Password berhasil direset!";
    } else {
        $message = "❌ Data tidak cocok atau bukan akun guru.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password Guru</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ecfdf5;
            font-family: 'Segoe UI', sans-serif;
        }

        .container-box {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
        }

        .left-section {
            background-color: #d1fae5;
            flex: 1;
            min-width: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .left-section h2 {
            color: #065f46;
            font-weight: 700;
            font-size: 2rem;
        }

        .left-section p {
            color: #047857;
            margin-bottom: 30px;
            font-size: 1rem;
        }

        .left-section img {
            width: 70%;
            max-width: 260px;
        }

        .right-section {
            flex: 1;
            min-width: 300px;
            padding: 50px 40px;
        }

        .right-section h4 {
            color: #065f46;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .form-label {
            color: #047857;
            font-weight: 500;
        }

        .btn-success {
            background-color: #15803d;
            border: none;
            padding: 10px;
            font-weight: 500;
        }

        .btn-success:hover {
            background-color: #166534;
        }

        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: #047857;
            font-size: 0.95rem;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .left-section, .right-section {
                border-radius: 0;
                padding: 30px 20px;
            }

            .container-box {
                border-radius: 0;
            }
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="container-box mx-auto" style="max-width: 500px;">
        <div class="right-section">
            <h4>Reset Password Akun Guru</h4>

            <?php if ($message): ?>
                <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password baru" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Reset Password</button>
            </form>

            <a href="login_guru.php" class="back-link">← Kembali ke Login</a>
        </div>
    </div>
</div>

</body>
</html>
