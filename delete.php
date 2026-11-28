<?php
include("config.php");

if( isset($_GET['nim']) ){
    $nim = $_GET['nim'];
    $sql = "DELETE FROM mahasiswa WHERE nim=$nim";
    $query = mysqli_query($db, $sql);

    if( $query ){
        header('Location: data-mahasiswa.php');
    } else {
        die("data gagal dihapus");
    }
} else {
    die("akses dilarang!");
}
?>