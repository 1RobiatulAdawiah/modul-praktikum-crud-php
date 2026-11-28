<?php
include("config.php");

if(isset($_GET['id_admin']) ){
    $id_admin = $_GET['id_admin'];
    $sql = "DELETE FROM admin WHERE id_admin=$id_admin";
    $query = mysqli_query($db, $sql);
    
    if( $query){
        header('Location: data-admin.php');
    } else {
        die("data gagal dihapus");
    }
} else {
    die("akses dilarang!");
}
?>