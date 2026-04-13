<?php
// 1. Paksa munculkan error
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'koneksi.php'; 

echo "Skrip berjalan... "; // Cek apakah file ini terbaca

if (isset($_POST['login'])) {
    $nisn_input = $_POST['nisn'];
    $nis_input  = $_POST['nis'];

    echo "Mencoba login dengan NISN: $nisn_input ... ";

    // 2. Query ke database
    $query = mysqli_query($conn, "SELECT * FROM siswa WHERE nisn='$nisn_input' AND nis='$nis_input'");

    if (!$query) {
        die("Error pada Query: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['status'] = "login";
        $_SESSION['nisn']   = $data['nisn'];
        
        echo "Login Berhasil! Mengalihkan...";
        header("Location: pengumuman.php");
        exit;
    } else {
        echo "Login Gagal! NISN atau NIS tidak ditemukan di database.";
        // Untuk tes, jangan redirect dulu agar pesannya terbaca
        // header("location:index.php?pesan=gagal");
    }
} else {
    echo "Tombol login belum diklik atau atribut 'name' di form salah.";
}
?>