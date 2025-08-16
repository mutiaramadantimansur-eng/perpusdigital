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
$query = "SELECT * FROM users WHERE id = $admin_id AND role = 'admin'";
$result = $conn->query($query);
$admin = $result->fetch_assoc();

$foto_profil = !empty($admin['foto_profil']) ? $admin['foto_profil'] : 'default.png';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f5f6fa;
            font-family: 'Segoe UI', sans-serif;
            color: #2d3436;
        }

        .profile-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            padding: 40px 30px;
            max-width: 450px;
            margin: 80px auto;
            text-align: center;
        }

        .profile-card img {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #dfe6e9;
            margin-bottom: 20px;
        }

        .profile-card h4 {
            font-size: 22px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .profile-card p {
            font-size: 14px;
            color: #636e72;
        }

        .btn-group-custom a {
            margin: 0 8px;
            border-radius: 10px;
            font-size: 14px;
            padding: 10px 16px;
        }

        .btn-edit {
            background-color: #6c757d;
            color: #fff;
        }

        .btn-edit:hover {
            background-color: #5a6268;
        }

        .btn-back {
            background-color: #f1f2f6;
            color: #2d3436;
            border: 1px solid #dcdde1;
        }

        .btn-back:hover {
            background-color: #dcdde1;
        }

        .icon {
            font-size: 16px;
            vertical-align: -2px;
        }
    </style>
</head>
<body>
    <div class="profile-card">
        <img src="uploads/<?= htmlspecialchars($foto_profil) ?>" alt="Foto Profil Admin">
        <h4><?= htmlspecialchars($admin['nama_lengkap']) ?></h4>
        <p><?= htmlspecialchars($admin['email']) ?></p>

        <div class="btn-group-custom mt-4">
            <a href="edit_profil_admin.php" class="btn btn-edit">
                <i class="bi bi-pencil icon me-1"></i>Edit Profil
            </a>
            <a href="admin_dashboard.php" class="btn btn-back">
                <i class="bi bi-arrow-left icon me-1"></i>Kembali
            </a>
        </div>
    </div>
</body>
</html>
