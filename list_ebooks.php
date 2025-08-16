<?php
$conn = new mysqli("localhost", "root", "", "eperpus");

// Simulasi login
$isGuru = false;
$jurusan_id = 1; // contoh: 1 = Manajemen Perkantoran
$kelas_id = 2;

if ($isGuru) {
    $result = $conn->query("SELECT * FROM ebooks WHERE untuk_guru = 1");
} else {
    $stmt = $conn->prepare("SELECT * FROM ebooks WHERE untuk_guru = 0 AND jurusan_id = ? AND kelas_id = ?");
    $stmt->bind_param("ii", $jurusan_id, $kelas_id);
    $stmt->execute();
    $result = $stmt->get_result();
}

// Kelompokkan berdasarkan jurusan
$ebooksByJurusan = [];
while ($ebook = $result->fetch_assoc()) {
    $ebooksByJurusan[$ebook['jurusan']][] = $ebook;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Koleksi E-Book</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f2f2f2;
            padding: 20px;
            margin: 0;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        .grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .card {
            width: 300px;
            background-color: #fff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin-top: 0;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 14px;
            color: #555;
            margin-bottom: 12px;
        }

        .card ul {
            padding-left: 18px;
            font-size: 13px;
        }

        .card ul li {
            margin-bottom: 8px;
        }

        .card a {
            color: #007bff;
            text-decoration: none;
        }

        .card a:hover {
            text-decoration: underline;
        }

        /* Warna berdasarkan jurusan */
        .bg-mp  { background-color: #f94144; color: white; }
        .bg-ak  { background-color: #577590; color: white; }
        .bg-pm  { background-color: #43aa8b; color: white; }
        .bg-ppl { background-color: #f9c74f; color: white; }

        /* Responsive */
        @media (max-width: 768px) {
            .card {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<h2>Koleksi E-Book</h2>

<div class="grid">
    <?php
    if (empty($ebooksByJurusan)) {
        echo "<p style='text-align:center;'>Tidak ada e-book yang tersedia untuk jurusan/kelas ini.</p>";
    } else {
        foreach ($ebooksByJurusan as $jurusan => $ebooks):
            // Warna kartu berdasarkan jurusan
            $class = match (strtolower($jurusan)) {
                'manajemen perkantoran' => 'bg-mp',
                'akuntansi dan keuangan' => 'bg-ak',
                'pemasaran' => 'bg-pm',
                'pengembangan perangkat lunak' => 'bg-ppl',
                default => ''
            };
        ?>
        <div class="card <?= $class ?>">
            <h3><?= htmlspecialchars($jurusan) ?></h3>
            <p>Koleksi e-book untuk jurusan ini:</p>
            <ul>
                <?php foreach ($ebooks as $ebook): ?>
                <li>
                    📘 <?= htmlspecialchars($ebook['judul']) ?> -
                    <?= htmlspecialchars($ebook['penulis']) ?> (<a href="<?= $ebook['file_path'] ?>" target="_blank">Lihat</a>)
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endforeach;
    }
    ?>
</div>

</body>
</html>
