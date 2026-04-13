<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
    $nis  = mysqli_real_escape_string($conn, $_POST['nis']);

    // Mencari siswa berdasarkan NISN (sebagai username) dan NIS (sebagai password)
    $query = mysqli_query($conn, "SELECT * FROM siswa WHERE nisn='$nisn' AND nis='$nis'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // Simpan data ke session agar bisa dipanggil di halaman pengumuman
        $_SESSION['status'] = "login";
        $_SESSION['nama']   = $data['nama'];
        $_SESSION['nisn']   = $data['nisn'];

        header("location:pengumuman.php");
    } else {
        header("location:index.php?pesan=gagal");
    }
}
?>