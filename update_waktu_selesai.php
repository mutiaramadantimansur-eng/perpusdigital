<?php
session_start();
include 'db/koneksi.php';

if (isset($_SESSION['usage_log_id'])) {
    $usage_log_id = $_SESSION['usage_log_id'];
    $waktu_selesai = date('Y-m-d H:i:s');

    $sql = "UPDATE ebook_usage SET waktu_selesai = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $waktu_selesai, $usage_log_id);
    $stmt->execute();

    unset($_SESSION['usage_log_id']);
    unset($_SESSION['usage_ebook_id']);
}
?>
