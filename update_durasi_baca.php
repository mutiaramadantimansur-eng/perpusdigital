<?php
session_start();
include 'db/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    http_response_code(403);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['statistik_id']) || !isset($data['waktu_selesai'])) {
    http_response_code(400);
    exit();
}

$statistik_id = (int) $data['statistik_id'];
$waktu_selesai = $data['waktu_selesai'];

// Ambil waktu_mulai dari DB
$sql = "SELECT waktu_mulai FROM statistik_baca WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $statistik_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    http_response_code(404);
    exit();
}

$row = $result->fetch_assoc();
$waktu_mulai = $row['waktu_mulai'];

// Hitung durasi dalam detik
$start = new DateTime($waktu_mulai);
$end = new DateTime($waktu_selesai);
$durasi = $end->getTimestamp() - $start->getTimestamp();
if ($durasi < 0) $durasi = 0;

// Update durasi dan waktu_selesai
$sqlUpdate = "UPDATE statistik_baca SET waktu_selesai = ?, durasi_detik = ? WHERE id = ?";
$stmtUpdate = $conn->prepare($sqlUpdate);
$stmtUpdate->bind_param("sii", $waktu_selesai, $durasi, $statistik_id);
$stmtUpdate->execute();

http_response_code(200);
