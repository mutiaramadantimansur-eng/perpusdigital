<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include 'db/koneksi.php';

// Escape input untuk mencegah SQL injection
$judul     = mysqli_real_escape_string($conn, $_POST['judul']);
$penulis   = mysqli_real_escape_string($conn, $_POST['penulis']);
$kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
$jurusan   = isset($_POST['jurusan']) ? mysqli_real_escape_string($conn, $_POST['jurusan']) : NULL;
$kelas     = isset($_POST['kelas']) ? mysqli_real_escape_string($conn, $_POST['kelas']) : NULL;
$untuk_guru = isset($_POST['untuk_guru']) ? 1 : 0;

$namaFile  = $_FILES['file']['name'];
$tmp       = $_FILES['file']['tmp_name'];
$folderTujuan = "ebooks/";
$path      = $folderTujuan . time() . "_" . basename($namaFile);

if (move_uploaded_file($tmp, $path)) {
    $sql = "INSERT INTO ebooks (judul, penulis, kategori, file_path, jurusan_id, kelas_id, untuk_guru) 
            VALUES ('$judul', '$penulis', '$kategori', '$path', 
                    " . ($untuk_guru ? "NULL" : "'$jurusan'") . ", 
                    " . ($untuk_guru ? "NULL" : "'$kelas'") . ", 
                    $untuk_guru)";
    if (mysqli_query($conn, $sql)) {
        header("Location: koleksi.php");
        exit;
    } else {
        echo "Gagal menyimpan ke database: " . mysqli_error($conn);
    }
} else {
    echo "Upload gagal. Pastikan file valid.";
}
?>
