<?php
file_put_contents('log_update_durasi.txt', date('Y-m-d H:i:s') . " - Called with statistik_id: " . ($_POST['statistik_id'] ?? 'none') . "\n", FILE_APPEND);

include 'db/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $statistik_id = intval($_POST['statistik_id'] ?? 0);

    if ($statistik_id > 0) {
        $stmt = $conn->prepare("SELECT waktu_mulai FROM statistik_penggunaan WHERE id = ?");
        $stmt->bind_param("i", $statistik_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $waktu_mulai = strtotime($row['waktu_mulai']);
            $waktu_selesai = time();
            $durasi_detik = $waktu_selesai - $waktu_mulai;

            $stmt2 = $conn->prepare("UPDATE statistik_penggunaan SET waktu_selesai = NOW(), durasi = ? WHERE id = ?");
            $stmt2->bind_param("ii", $durasi_detik, $statistik_id);
            $stmt2->execute();

            if ($stmt2->affected_rows > 0) {
                file_put_contents('log_update_durasi.txt', date('Y-m-d H:i:s') . " - Update berhasil untuk statistik_id: $statistik_id\n", FILE_APPEND);
            } else {
                file_put_contents('log_update_durasi.txt', date('Y-m-d H:i:s') . " - Update GAGAL untuk statistik_id: $statistik_id\n", FILE_APPEND);
            }
        } else {
            file_put_contents('log_update_durasi.txt', date('Y-m-d H:i:s') . " - Statistik id tidak ditemukan: $statistik_id\n", FILE_APPEND);
        }
    }
}
?>
