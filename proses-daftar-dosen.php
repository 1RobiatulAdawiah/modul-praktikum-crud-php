<?php
include("config.php");
if(isset($_POST['daftar'])){

    $kode_dosen = $_POST['kode_dosen'];
    $nama_dosen = $_POST['nama_dosen'];
    $gelar = $_POST['gelar'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $kode_prodi = $_POST['kode_prodi'];
    $status = $_POST['status'];

    $sql = "INSERT INTO dosen (kode_dosen, nama_dosen, gelar, no_hp, email, alamat, kode_prodi, status)
    VALUE ( '$kode_dosen', '$nama_dosen', '$gelar','$no_hp', '$email', '$alamat', '$kode_prodi', '$status')";
    $query = mysqli_query($db, $sql);

    if( $query) {
        header('Location: data-dosen.php?status=sukses');
    } else {
        header('Location: index.php?status=gagal');
    }

    } else {
        die("Akses dilarang...");
    }
?>