<?php
session_start();
include("config.php");

if(isset($_POST['simpan']) && isset($_SESSION['nim'])){
    $nim = $_SESSION['nim'];
    $semester = $_POST['semester'];

    if(empty($_POST['kode_matkul'])){
        die("Pilih minimal satu mata kuliah !");
    }

    foreach($_POST['kode_matkul'] as $kode){
        // lewati kalau matkul ini sudah diambil
        $cek = mysqli_prepare($db, "SELECT id_krs FROM krs WHERE nim=? AND kode_matkul=?");
        mysqli_stmt_bind_param($cek, "ss", $nim, $kode);
        mysqli_stmt_execute($cek);
        if(mysqli_num_rows(mysqli_stmt_get_result($cek)) > 0) continue;

        $stmt = mysqli_prepare($db, "INSERT INTO krs (nim, kode_matkul, semester) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $nim, $kode, $semester);
        mysqli_stmt_execute($stmt);
    }
    header('Location: tampilan-krs.php');
} else {
    die("Akses dilarang !");
}
?>