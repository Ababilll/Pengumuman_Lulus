<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:index.php?pesan=belum_login");
    exit;
}

// Data simulasi lulus, biasanya di database ada kolom 'keterangan'
// Jika di database kamu belum ada kolom lulus/tidak, kita asumsikan lulus semua dulu
$status_lulus = true; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pengumuman Kelulusan</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            max-width: 500px;
            margin: 50px auto;
            text-align: center;
        }
        .identitas {
            text-align: left;
            margin: 20px 0;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 8px;
        }
        .status-box {
            font-size: 24px;
            font-weight: bold;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            text-transform: uppercase;
        }
        .lulus {
            background-color: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }
        .tidak-lulus {
            background-color: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }
        .btn-keluar {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <div class="card">
        <img src="img/logo-final2-copy.png" alt="Logo Sekolah" height="80">
        <h2>HASIL KELULUSAN</h2>
        <hr>
        
        <div class="identitas">
            <table>
                <tr><td>Nama</td><td>: <strong><?php echo $_SESSION['nama']; ?></strong></td></tr>
                <tr><td>NISN</td><td>: <?php echo $_SESSION['nisn']; ?></td></tr>
            </table>
        </div>

        <p>Berdasarkan hasil rapat dewan guru SMAN 1 Dander, Anda dinyatakan:</p>

        <?php if($status_lulus): ?>
            <div class="status-box lulus">
                🎉 LULUS 🎉
            </div>
            <p style="margin-top:15px;">Selamat atas keberhasilan Anda!</p>
        <?php else: ?>
            <div class="status-box tidak-lulus">
                TIDAK LULUS
            </div>
            <p style="margin-top:15px;">Jangan berkecil hati, tetap semangat!</p>
        <?php endif; ?>

        <a href="logout.php" class="btn-keluar">Keluar dari Sistem</a>
    </div>

</body>
</html>