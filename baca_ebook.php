<?php
session_start();
include 'db/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header('Location: login_siswa.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$ebook_id = intval($_GET['id'] ?? 0);

// Validasi e-book
$ebook = $conn->query("SELECT * FROM ebooks WHERE id = $ebook_id")->fetch_assoc();
if (!$ebook) {
    echo "E-Book tidak ditemukan.";
    exit();
}

// Catat waktu mulai baca
$conn->query("INSERT INTO statistik_penggunaan (user_id, ebook_id, waktu_mulai) VALUES ($user_id, $ebook_id, NOW())");
$statistik_id = $conn->insert_id;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Baca E-Book</title>
    <script>
        let startTime = new Date();

        window.addEventListener("beforeunload", function () {
            const endTime = new Date();
            const durasi = Math.floor((endTime - startTime) / 1000); // durasi dalam detik

            const data = new FormData();
            data.append("statistik_id", "<?= $statistik_id ?>");
            data.append("durasi", durasi);

            navigator.sendBeacon("simpan_durasi.php", data);
        });
    </script>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
        }
    </style>
</head>
<body>
    <iframe src="<?= htmlspecialchars($ebook['file_path']) ?>" width="100%" height="100%" style="border: none;"></iframe>
</body>
</html>
