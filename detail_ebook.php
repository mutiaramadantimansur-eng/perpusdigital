<?php
require 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: koleksi.php");
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM ebooks WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "E-Book tidak ditemukan.";
    exit;
}

$ebook = $result->fetch_assoc();
?>

<h2><?= htmlspecialchars($ebook['judul']) ?></h2>
<p><strong>Pengarang:</strong> <?= htmlspecialchars($ebook['pengarang'] ?? 'Tidak tersedia') ?></p>
<p><strong>Tahun Terbit:</strong> <?= htmlspecialchars($ebook['tahun_terbit'] ?? 'Tidak tersedia') ?></p>
<p><strong>Sinopsis:</strong><br> <?= nl2br(htmlspecialchars($ebook['sinopsis'] ?? 'Tidak tersedia')) ?></p>

<?php if (!empty($ebook['cover_path'])): ?>
    <img src="<?= htmlspecialchars($ebook['cover_path']) ?>" alt="Cover E-Book" style="max-width:200px;">
<?php endif; ?>

<p><a href="<?= htmlspecialchars($ebook['file_path']) ?>" target="_blank">Download / Preview E-Book</a></p>

<p><a href="koleksi.php">Kembali ke koleksi</a></p>
