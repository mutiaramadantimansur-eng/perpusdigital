<?php
$conn = new mysqli("localhost", "root", "", "eperpus");
$result = $conn->query("SELECT * FROM ebooks WHERE untuk_guru = 0 ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Daftar E-Book Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background: #eef4f7;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .header {
            background: linear-gradient(135deg, #43cea2, #185a9d);
            color: white;
            padding: 2.5rem 1rem;
            border-radius: 0 0 25px 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: relative;
            text-align: center;
        }

        .header h2 {
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .header p {
            font-size: 1rem;
            opacity: 0.95;
        }

        .btn-kembali {
            position: absolute;
            top: 20px;
            left: 20px;
            background-color: rgba(255,255,255,0.2);
            color: white;
            font-size: 1.4rem;
            border: none;
            border-radius: 50%;
            padding: 8px 12px;
        }

        .btn-kembali:hover {
            background-color: rgba(255,255,255,0.4);
        }

        .container {
            max-width: 1080px;
            margin: -30px auto 40px;
            padding: 0 20px;
        }

        .upload-buttons {
            margin: 40px 0 20px;
        }

        .upload-buttons .btn {
            width: 100%;
            font-weight: 600;
            font-size: 1rem;
            padding: 12px 16px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        .btn-upload-siswa {
            background-color: #0d6efd;
            color: white;
        }

        .btn-upload-siswa:hover {
            background-color: #0b5ed7;
        }

        .btn-upload-guru {
            background-color: #198754;
            color: white;
        }

        .btn-upload-guru:hover {
            background-color: #157347;
        }

        .card {
            background-color: #ffffff;
            border-radius: 14px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.05);
            padding: 2rem;
        }

        .table thead th {
            background-color: #f0f4f7;
            text-align: center;
            font-weight: 600;
            font-size: 0.95rem;
            color: #444;
        }

        .table td {
            vertical-align: middle;
            font-size: 0.95rem;
        }

        .table-hover tbody tr:hover {
            background-color: #f8fbff;
        }

        .footer {
            text-align: center;
            padding: 20px;
            font-size: 0.9rem;
            color: #888;
        }

        @media (max-width: 576px) {
            .upload-buttons .btn {
                font-size: 0.9rem;
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <a href="admin_dashboard.php" class="btn btn-kembali" title="Kembali"><i class="bi bi-arrow-left"></i></a>
    <h2>📚 Daftar E-Book Siswa</h2>
    <p>Manajemen koleksi e-book interaktif dan edukatif untuk siswa</p>
</div>

<!-- Konten -->
<div class="container">
    <!-- Tombol Upload -->
    <div class="upload-buttons row g-3 justify-content-center">
        <div class="col-md-6 col-lg-5">
            <a href="upload_ebook.php?untuk=siswa" class="btn btn-upload-siswa"><i class="bi bi-upload me-2"></i>Upload E-Book Siswa</a>
        </div>
        <div class="col-md-6 col-lg-5">
            <a href="upload_ebook.php?untuk=guru" class="btn btn-upload-guru"><i class="bi bi-upload me-2"></i>Upload E-Book Guru</a>
        </div>
    </div>

<!-- Footer -->
<div class="footer">
    &copy; <?= date('Y') ?> PUSDIS - E-Perpustakaan Sekolah Digital
</div>

</body>
</html>
