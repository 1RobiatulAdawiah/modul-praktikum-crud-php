<?php
include("config.php");
if(isset($_POST['daftar'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $status = $_POST['status'];

    $sql = "INSERT INTO admin (username, password, status) VALUE ('$username', '$password', '$status')";
    $query = mysqli_query($db, $sql);
    
if( $query ) {
        header('Location: data-admin.php?status=sukses');
} else {
        header('Location: index.php?status=gagal');
}

} else {
    die("Akses dilarang...");
}
?>