<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php'; // file koneksi database

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    $admin_id = $_SESSION['admin_id'];

    if ($new_pass !== $confirm_pass) {
        $message = "Password baru dan konfirmasi tidak cocok!";
    } else {
        // cek password lama
        $sql = "SELECT password FROM admin WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if (password_verify($old_pass, $row['password'])) {
            // update password baru
            $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
            $update = "UPDATE admin SET password = ? WHERE id = ?";
            $stmt2 = $conn->prepare($update);
            $stmt2->bind_param("si", $new_hash, $admin_id);
            if ($stmt2->execute()) {
                $message = "Password berhasil diubah.";
            } else {
                $message = "Gagal mengubah password.";
            }
        } else {
            $message = "Password lama salah.";
        }
    }
}
?>

<h2>Ganti Password</h2>
<form method="POST" action="">
    <label>Password Lama:</label><br>
    <input type="password" name="old_password" required><br><br>

    <label>Password Baru:</label><br>
    <input type="password" name="new_password" minlength="6" required><br><br>

    <label>Konfirmasi Password Baru:</label><br>
    <input type="password" name="confirm_password" minlength="6" required><br><br>

    <button type="submit">Ganti Password</button>
</form>
<p><?= $message ?></p>
