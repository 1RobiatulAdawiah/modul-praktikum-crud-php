<?php
include("config.php");

if(isset($_GET['kode_matkul'])){
    $kode_matkul = $_GET['kode_matkul'];
    $sql = "DELETE FROM matakuliah WHERE kode_matkul='$kode_matkul'";
    $query = mysqli_query($db, $sql);

    if( $query ){
        header('Location: data-matakuliah.php');
    } else {
        die("data gagal dihapus");
    }
} else {
die("akses dilarang!");
}
?>