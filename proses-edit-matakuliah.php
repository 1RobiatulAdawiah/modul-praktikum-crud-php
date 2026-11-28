<?php
include("config.php");

if(isset($_POST['simpan'])){
    $kode_matkul = $_POST['kode_matkul'];
    $nama_matkul = $_POST['nama_matkul'];
    $sks = $_POST['sks'];

    $sql = "UPDATE matakuliah SET nama_matkul='$nama_matkul', sks='$sks' WHERE kode_matkul=$kode_matkul";
    $query = mysqli_query($db, $sql);
    
    if( $query) {
        header('Location: data-matakuliah.php');
    } else {
        die("Gagal mengedit");
    }
} else {
    die("Akses dilarang !");
}
?>