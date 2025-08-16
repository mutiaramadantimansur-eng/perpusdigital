<?php
$conn = new mysqli("localhost", "root", "", "eperpus");

$upload_message = "";

// Tentukan apakah upload untuk guru atau siswa dari parameter URL
$untuk_guru = ($_GET['untuk'] ?? '') === 'guru' ? 1 : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $kategori = $_POST['kategori'];

    // Ambil data jurusan dan kelas (opsional)
    $jurusan_id = !empty($_POST['jurusan_id']) ? $_POST['jurusan_id'] : null;
    $kelas_id = !empty($_POST['kelas_id']) ? $_POST['kelas_id'] : null;

    // Jika untuk siswa, jurusan dan kelas wajib diisi
    if (!$untuk_guru && (empty($jurusan_id) || empty($kelas_id))) {
        $upload_message = "❌ Jurusan dan Kelas harus dipilih untuk buku siswa.";
    } else {
        // Proses file upload
        $file_name = $_FILES['ebook_file']['name'];
        $tmp_name = $_FILES['ebook_file']['tmp_name'];
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_path = $upload_dir . time() . "_" . basename($file_name);

        if (move_uploaded_file($tmp_name, $file_path)) {
            $stmt = $conn->prepare("INSERT INTO ebooks (judul, penulis, kategori, file_path, jurusan_id, kelas_id, untuk_guru) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssiis", $judul, $penulis, $kategori, $file_path, $jurusan_id, $kelas_id, $untuk_guru);
            $stmt->execute();
            $upload_message = "✅ E-Book berhasil diunggah.";
        } else {
            $upload_message = "❌ Gagal mengunggah file.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload E-Book <?= $untuk_guru ? 'Guru' : 'Siswa' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom right, #c1e9f7, #baf7d2);
            min-height: 100vh;
        }
        .upload-header {
            background: linear-gradient(to right, #00bcd4, #4caf50);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem 0.5rem 0 0;
            font-weight: 600;
            font-size: 1.5rem;
        }
        .upload-card {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1);
            overflow: hidden;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="upload-card mx-auto" style="max-width: 700px;">
        <div class="upload-header">
            📤 Upload E-Book untuk <?= $untuk_guru ? 'Guru' : 'Siswa' ?>
        </div>
        <div class="p-4">
            <a href="kelola_ebook.php" class="btn btn-outline-secondary mb-3">
                ← Kembali
            </a>

            <?php if ($upload_message): ?>
                <div class="alert alert-info"><?= htmlspecialchars($upload_message) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penulis</label>
                        <input type="text" name="penulis" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">File (PDF/EPUB)</label>
                        <input type="file" name="ebook_file" class="form-control" accept=".pdf,.epub" required>
                    </div>

                    <!-- Jurusan & Kelas -->
                    <div class="col-md-6">
                        <label class="form-label">Jurusan <?= $untuk_guru ? '(Opsional)' : '' ?></label>
                        <select name="jurusan_id" class="form-select" <?= $untuk_guru ? '' : 'required' ?>>
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="1">Manajemen Perkantoran</option>
                            <option value="2">Akuntansi dan Keuangan Lembaga</option>
                            <option value="3">Pemasaran</option>
                            <option value="4">Pengembangan Perangkat Lunak</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kelas <?= $untuk_guru ? '(Opsional)' : '' ?></label>
                        <select name="kelas_id" class="form-select" <?= $untuk_guru ? '' : 'required' ?>>
                            <option value="">-- Pilih Kelas --</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-success mt-4 w-100">
                    <i class="bi bi-upload"></i> Upload E-Book
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
