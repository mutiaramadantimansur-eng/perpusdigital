<?php 
session_start();
include 'db/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guru') {
    header('Location: login_guru.php');
    exit();
}

$ebook_id = intval($_GET['ebook_id'] ?? 0);
if ($ebook_id <= 0) {
    die("E-book tidak ditemukan.");
}

$sql = $conn->prepare("SELECT * FROM ebooks WHERE id = ?");
$sql->bind_param("i", $ebook_id);
$sql->execute();
$result = $sql->get_result();
if ($result->num_rows === 0) {
    die("E-book tidak ditemukan.");
}

$ebook = $result->fetch_assoc();
if (!file_exists($ebook['file_path'])) {
    die("File e-book tidak ditemukan di server.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Baca E-Book - <?= htmlspecialchars($ebook['judul']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-4">
    <a href="guru_dashboard.php" class="btn btn-outline-secondary mb-3">← Kembali ke Dashboard</a>
    <h3><?= htmlspecialchars($ebook['judul']) ?></h3>
    <embed src="<?= htmlspecialchars($ebook['file_path']) ?>" type="application/pdf" width="100%" height="600px" />
</div>
</body>
</html>
