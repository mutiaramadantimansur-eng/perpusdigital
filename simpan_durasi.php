<?php
include 'db/koneksi.php';

$statistik_id = $_POST['statistik_id'] ?? null;
$durasi = $_POST['durasi'] ?? null;

if ($statistik_id && $durasi !== null) {
    $stmt = $conn->prepare("UPDATE statistik_penggunaan SET waktu_selesai = NOW(), durasi = ? WHERE id = ?");
    $stmt->bind_param("ii", $durasi, $statistik_id);
    $stmt->execute();
}
?>
