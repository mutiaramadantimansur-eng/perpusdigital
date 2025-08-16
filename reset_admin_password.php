<?php
include 'db/koneksi.php';

// Password baru yang kamu mau, ganti sesuai keinginan
$password_baru = 'admin123';

// Hash password baru
$hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);

// Update password admin di database
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
$stmt->bind_param("s", $hash_baru);

if ($stmt->execute()) {
    echo "Password admin berhasil di-reset.<br>";
    echo "Password baru: " . htmlspecialchars($password_baru);
} else {
    echo "Gagal reset password: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
