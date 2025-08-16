<?php
session_start();
include 'db/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['statistik_id'])) {
    $id = intval($_POST['statistik_id']);
    $stmt = $conn->prepare("DELETE FROM statistik_penggunaan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header('Location: statistik_penggunaan.php');
exit();
