<?php
include("config.php");
if(isset($_POST['daftar_matakuliah'])){

 $kode_matkul = $_POST['kode_matkul'];
 $nama_matkul = $_POST['nama_matkul'];
 $sks = $_POST['sks'];


 $sql = "INSERT INTO matakuliah (kode_matkul, nama_matkul, sks) VALUE ('$kode_matkul', '$nama_matkul','$sks')";
 $query = mysqli_query($db, $sql);

if( $query) {
        header('Location: data-matakuliah.php?status=sukses');
 } else {
        header('Location: index.php?status=gagal');
 }

} else {
 die("Akses dilarang...");
}
?>